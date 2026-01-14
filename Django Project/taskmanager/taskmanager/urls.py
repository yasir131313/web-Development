from django.http import JsonResponse
from django.urls import path, include
from django.contrib import admin
from django.urls import path, include  # Ensure path and include are also imported

from django.urls import path
from rest_framework_simplejwt.views import TokenObtainPairView, TokenRefreshView



def home(request):
    return JsonResponse({"message": "Welcome to Task Manager API!"})

urlpatterns = [
    path('', home),  # 👈 This handles requests to "/"
    path('admin/', admin.site.urls),
    path('api/', include('tasks.urls')),  # Make sure this matches your app's name
    path('api/token/', TokenObtainPairView.as_view(), name='token_obtain_pair'),
    path('api/token/refresh/', TokenRefreshView.as_view(), name='token_refresh'),
]
