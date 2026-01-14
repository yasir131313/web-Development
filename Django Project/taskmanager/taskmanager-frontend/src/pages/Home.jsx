import React from "react";
import { Container, Typography, Button, Box } from "@mui/material";
import { Link } from "react-router-dom";
import Navbar from "../components/Navbar";
import Footer from "../components/Footer";

const Home = () => {
  return (
    <>
      <Navbar />
      <Container 
        maxWidth="md"
        sx={{
          display: "flex",
          flexDirection: "column",
          alignItems: "center",
          justifyContent: "center",
          height: "80vh",
          textAlign: "center",
        }}
      >
        <Typography variant="h3" fontWeight="bold" gutterBottom>
          Welcome to Task Manager
        </Typography>
        <Typography variant="h6" color="text.secondary" gutterBottom>
          A simple and efficient way to track your tasks and projects.
        </Typography>
        
        <Box sx={{ mt: 4 }}>
          <Button
            variant="contained"
            color="primary"
            size="large"
            component={Link}
            to="/tasks"
            sx={{ mr: 2 }}
          >
            View Tasks
          </Button>
          
          <Button
            variant="outlined"
            color="secondary"
            size="large"
            component={Link}
            to="/login"
          >
            Login
          </Button>
        </Box>
      </Container>
      <Footer />
    </>
  );
};

export default Home;
