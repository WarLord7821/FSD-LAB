const express = require("express");
const mongoose = require("mongoose");
const cors = require("cors");

const app = express();
app.use(express.json());
app.use(cors());

// MongoDB Connection
mongoose.connect("mongodb://127.0.0.1:27017/studentDB");

// Schema
const studentSchema = new mongoose.Schema({
  firstName: String,
  lastName: String,
  rollNo: String,
  password: String,
  contact: String
});

const Student = mongoose.model("Student", studentSchema);

// CREATE
app.post("/add", async (req, res) => {
  const student = new Student(req.body);
  await student.save();
  res.send("Student Added");
});

// READ
app.get("/students", async (req, res) => {
  const data = await Student.find();
  res.json(data);
});

// DELETE
app.delete("/delete/:rollNo", async (req, res) => {
  await Student.deleteOne({ rollNo: req.params.rollNo });
  res.send("Deleted");
});

// UPDATE
app.put("/update/:rollNo", async (req, res) => {
  await Student.updateOne(
    { rollNo: req.params.rollNo },
    { $set: req.body }
  );
  res.send("Updated");
});

// SERVER
app.listen(5000, () => {
  console.log("Server running on port 5000");
});