import React from "react";
import { Box, Typography } from "@mui/material";

const Footer = () => {
  return (
    <Box 
      sx={{
        position: "absolute",
        bottom: 0,
        width: "100%",
        textAlign: "center",
        padding: 2,
        bgcolor: "primary.main",
        color: "white",
      }}
    >
      <Typography variant="body2">© {new Date().getFullYear()} Task Manager. All rights reserved.</Typography>
    </Box>
  );
};

export default Footer;
