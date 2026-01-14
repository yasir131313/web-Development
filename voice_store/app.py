from flask import Flask, render_template, request, redirect, session, flash, url_for, send_from_directory
from flask_sqlalchemy import SQLAlchemy
from werkzeug.security import generate_password_hash, check_password_hash
from products import products  # your products list/dict with 'id', 'name', 'price', 'image'

app = Flask(__name__)
app.secret_key = 'secret123'  # required for session & flash

# ====== MySQL (XAMPP) configuration ======
app.config['SQLALCHEMY_DATABASE_URI'] = 'mysql+pymysql://root:@localhost/shopping_db'
app.config['SQLALCHEMY_TRACK_MODIFICATIONS'] = False
db = SQLAlchemy(app)

# ====== User Model ======
class User(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    full_name = db.Column(db.String(100), nullable=False)
    email = db.Column(db.String(120), unique=True, nullable=False)
    password_hash = db.Column(db.String(255), nullable=False)
    created_at = db.Column(db.DateTime, server_default=db.func.current_timestamp())

# Create tables automatically
with app.app_context():
    db.create_all()

# ====== Serve static files ======
@app.route('/<filename>')
def serve_static(filename):
    return send_from_directory('.', filename)

# ====== Home Page ======
@app.route('/')
def index():
    return render_template('index.html')

# ====== Signup ======
@app.route('/signup', methods=['GET', 'POST'])
def signup():
    if request.method == 'POST':
        full_name = request.form['full_name']
        email = request.form['email']
        password = request.form['password']

        # Check if user already exists
        existing_user = User.query.filter_by(email=email).first()
        if existing_user:
            flash('Email already registered', 'danger')
            return redirect('/signup')

        # Hash password
        hashed_password = generate_password_hash(password)

        # Save user
        new_user = User(full_name=full_name, email=email, password_hash=hashed_password)
        db.session.add(new_user)
        db.session.commit()

        flash('Signup successful! Please log in.', 'success')
        return redirect('/login')

    return render_template('signup.html')

# ====== Login ======
@app.route('/login', methods=['GET', 'POST'])
def login():
    if request.method == 'POST':
        email = request.form['email']
        password = request.form['password']

        user = User.query.filter_by(email=email).first()
        if user and check_password_hash(user.password_hash, password):
            session['user'] = user.email
            flash(f'Welcome, {user.full_name}!', 'success')
            return redirect('/products')
        else:
            flash('Invalid credentials', 'danger')
            return redirect('/login')

    return render_template('login.html')

# ====== Logout ======
@app.route('/logout')
def logout():
    session.pop('user', None)
    session.pop('cart', None)
    flash('Logged out successfully.', 'info')
    return redirect('/')

# ====== Products Page ======
@app.route('/products')
def show_products():
    if 'user' not in session:
        return redirect('/login')
    return render_template('products.html', products=products)

# ====== Add to Cart ======
@app.route('/add_to_cart/<int:product_id>')
def add_to_cart(product_id):
    if 'user' not in session:
        flash('Please log in first to add products to the cart.', 'warning')
        return redirect('/login')

    if 'cart' not in session:
        session['cart'] = []

    # Check product exists
    if not any(p['id'] == product_id for p in products):
        flash('Product not found.', 'danger')
        return redirect('/products')

    # Check if product already in cart
    exists = False
    for item in session['cart']:
        if item['id'] == product_id:
            exists = True
            break

    if not exists:
        session['cart'].append({'id': product_id, 'quantity': 1, 'color': 'Default'})
        session.modified = True
        flash('Product added to cart!', 'success')
    else:
        flash('Product already in cart.', 'info')

    return redirect('/products')

# ====== Cart Page ======
@app.route('/cart', methods=['GET', 'POST'])
def cart():
    if 'user' not in session:
        return redirect('/login')

    if request.method == 'POST':
        for item in session.get('cart', []):
            qty_key = f"qty_{item['id']}"
            color_key = f"color_{item['id']}"
            if qty_key in request.form:
                item['quantity'] = int(request.form[qty_key])
            if color_key in request.form:
                item['color'] = request.form[color_key]
        session.modified = True
        flash('Cart updated!', 'success')
        return redirect('/cart')

    cart_products = []
    for item in session.get('cart', []):
        product = next((p for p in products if p['id'] == item['id']), None)
        if product:
            prod_copy = product.copy()
            prod_copy['quantity'] = item['quantity']
            prod_copy['color'] = item['color']
            prod_copy['total_price'] = prod_copy['price'] * prod_copy['quantity']
            cart_products.append(prod_copy)

    return render_template('cart.html', products=cart_products)

# ====== Checkout ======
@app.route('/checkout', methods=['GET', 'POST'])
def checkout():
    if 'user' not in session:
        return redirect('/login')

    if request.method == 'POST':
        name = request.form['name']
        address = request.form['address']
        phone = request.form['phone']
        # Here you can save order to DB or process payment
        session.pop('cart', None)
        flash(f'Thank you {name}, your order has been placed!', 'success')
        return redirect('/')

    cart_products = []
    for item in session.get('cart', []):
        product = next((p for p in products if p['id'] == item['id']), None)
        if product:
            prod_copy = product.copy()
            prod_copy['quantity'] = item['quantity']
            prod_copy['color'] = item['color']
            cart_products.append(prod_copy)

    return render_template('checkout.html', products=cart_products)

# ====== About ======
@app.route('/about')
def about():
    return render_template('about.html')

# ====== Profile ======
@app.route('/profile')
def profile():
    if 'user' not in session:
        return redirect('/login')
    user = User.query.filter_by(email=session['user']).first()
    return render_template('profile.html', user=user)

# ====== Run App ======
if __name__ == '__main__':
    app.run(debug=True)
