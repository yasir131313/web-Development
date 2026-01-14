import React, { useState } from "react";
import { Container, Card, CardContent, Typography, TextField, Button, Box } from "@mui/material";
import axios from "axios";
import { useNavigate } from "react-router-dom";
import Navbar from "../components/Navbar";
import Footer from "../components/Footer";

const Login = () => {
  const [username, setUsername] = useState("");
  const [password, setPassword] = useState("");
  const [error, setError] = useState("");
  const navigate = useNavigate();

  const handleLogin = (e) => {
    e.preventDefault();
    setError("");

    axios
      .post("http://127.0.0.1:8000/api/token/", { username, password })
      .then((res) => {
        localStorage.setItem("token", res.data.access);
        navigate("/tasks");
      })
      .catch(() => {
        setError("Invalid username or password. Please try again.");
      });
  };

  return (
    <>
      <Navbar />
      <Container 
        maxWidth="xs"
        sx={{
          display: "flex",
          justifyContent: "center",
          alignItems: "center",
          height: "80vh",
        }}
      >
        <Card sx={{ width: "100%", padding: 3, boxShadow: 3, borderRadius: 3 }}>
          <CardContent>
            <Typography variant="h4" textAlign="center" fontWeight="bold" gutterBottom>
              Login
            </Typography>

            {error && (
              <Typography color="error" textAlign="center" sx={{ mb: 2 }}>
                {error}
              </Typography>
            )}

            <Box component="form" onSubmit={handleLogin} sx={{ display: "flex", flexDirection: "column", gap: 2 }}>
              <TextField 
                label="Username" 
                variant="outlined" 
                fullWidth 
                required 
                value={username}
                onChange={(e) => setUsername(e.target.value)}
              />
              <TextField 
                label="Password" 
                type="password" 
                variant="outlined" 
                fullWidth 
                required 
                value={password}
                onChange={(e) => setPassword(e.target.value)}
              />
              <Button type="submit" variant="contained" color="primary" fullWidth>
                Login
              </Button>
            </Box>
          </CardContent>
        </Card>
      </Container>
      <Footer />
    </>
  );
};

export default Login;
