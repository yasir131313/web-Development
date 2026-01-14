import React, { useEffect, useState } from "react";
import axios from "axios";
import { Container, Typography, Grid, Card, CardContent, Chip, Stack, CircularProgress } from "@mui/material";
import Header from "../components/Navbar";
import Footer from "../components/Footer";

// Priority Badge Colors
const priorityColors = {
  High: "error",
  Medium: "warning",
  Low: "success",
};

const Tasks = () => {
  const [tasks, setTasks] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    axios
      .get("http://127.0.0.1:8000/api/tasks/", {
        headers: { Authorization: `Bearer ${localStorage.getItem("token")}` },
      })
      .then((response) => {
        setTasks(response.data);
        setLoading(false);
      })
      .catch((error) => {
        console.error(error);
        setLoading(false);
      });
  }, []);

  return (
    <>
      <Header />
      <Container maxWidth="md" sx={{ mt: 4, mb: 4 }}>
        <Typography variant="h4" fontWeight="bold" mb={2}>
          Task List
        </Typography>

        {loading ? (
          <Stack alignItems="center" justifyContent="center" height="50vh">
            <CircularProgress />
          </Stack>
        ) : tasks.length === 0 ? (
          <Typography variant="h6" color="text.secondary">
            No tasks available.
          </Typography>
        ) : (
          <Grid container spacing={3}>
            {tasks.map((task) => (
              <Grid item xs={12} sm={6} md={4} key={task.id}>
                <Card sx={{ boxShadow: 3, borderRadius: 2 }}>
                  <CardContent>
                    <Typography variant="h6" fontWeight="bold">
                      {task.title}
                    </Typography>
                    <Typography variant="body2" color="text.secondary" sx={{ mt: 1, mb: 1 }}>
                      {task.description}
                    </Typography>
                    <Stack direction="row" justifyContent="space-between" alignItems="center">
                      <Chip label={task.priority} color={priorityColors[task.priority] || "default"} />
                      <Typography variant="body2" color="text.secondary">
                        Due: {task.due_date}
                      </Typography>
                    </Stack>
                    <Typography variant="body2" sx={{ mt: 1 }} color={task.status === "Completed" ? "success.main" : "warning.main"}>
                      Status: {task.status}
                    </Typography>
                  </CardContent>
                </Card>
              </Grid>
            ))}
          </Grid>
        )}
      </Container>
      <Footer />
    </>
  );
};

export default Tasks;
