import React, { useState, useEffect } from "react";

function App() {
  const [student, setStudent] = useState({
    firstName: "",
    lastName: "",
    rollNo: "",
    password: "",
    contact: ""
  });

  const [data, setData] = useState([]);

  const handleChange = (e) => {
    setStudent({ ...student, [e.target.name]: e.target.value });
  };

  const addStudent = async () => {
    await fetch("http://localhost:5000/add", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify(student)
    });
    fetchStudents();
  };

  const fetchStudents = async () => {
    const res = await fetch("http://localhost:5000/students");
    const result = await res.json();
    setData(result);
  };

  const deleteStudent = async (rollNo) => {
    await fetch(`http://localhost:5000/delete/${rollNo}`, {
      method: "DELETE"
    });
    fetchStudents();
  };

  useEffect(() => {
    fetchStudents();
  }, []);

  return (
    <div style={{ padding: "20px" }}>
      <h2>Student Management System</h2>

      <input name="firstName" placeholder="First Name" onChange={handleChange} />
      <input name="lastName" placeholder="Last Name" onChange={handleChange} />
      <input name="rollNo" placeholder="Roll No" onChange={handleChange} />
      <input name="password" placeholder="Password" onChange={handleChange} />
      <input name="contact" placeholder="Contact" onChange={handleChange} />

      <br /><br />

      <button onClick={addStudent}>Add Student</button>

      <h3>Student List</h3>

      <ul>
        {data.map((s) => (
          <li key={s.rollNo}>
            {s.firstName} {s.lastName} ({s.rollNo}) - {s.contact}
            <button onClick={() => deleteStudent(s.rollNo)}>Delete</button>
          </li>
        ))}
      </ul>
    </div>
  );
}

export default App;