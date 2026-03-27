import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { teacherService } from '../services/api';
import TeacherForm from '../components/TeacherForm';
import './Dashboard.css';

function Dashboard() {
  const [teachers, setTeachers] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [showForm, setShowForm] = useState(false);
  const navigate = useNavigate();

  const user = JSON.parse(localStorage.getItem('user') || '{}');

  useEffect(() => {
    if (!localStorage.getItem('token')) {
      navigate('/login');
      return;
    }
    loadTeachers();
  }, [navigate]);

  const loadTeachers = async () => {
    try {
      setLoading(true);
      const response = await teacherService.getAll();
      setTeachers(response.data.data || []);
    } catch (err) {
      setError(err.response?.data?.message || 'Failed to load teachers');
    } finally {
      setLoading(false);
    }
  };

  const handleLogout = () => {
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    navigate('/login');
  };

  const handleDelete = async (id) => {
    if (window.confirm('Are you sure you want to delete this teacher?')) {
      try {
        await teacherService.delete(id);
        setTeachers(teachers.filter((t) => t.id !== id));
      } catch (err) {
        setError(err.response?.data?.message || 'Failed to delete teacher');
      }
    }
  };

  return (
    <div className="dashboard">
      <div className="dashboard-header">
        <div className="header-content">
          <h1>Teacher Management System</h1>
          <div className="user-info">
            <span>Welcome, {user.first_name}</span>
            <button onClick={handleLogout} className="logout-btn">
              Logout
            </button>
          </div>
        </div>
      </div>

      <div className="dashboard-body">
        <div className="actions-bar">
          <h2>Teachers List</h2>
          <button
            onClick={() => setShowForm(true)}
            className="btn-add"
          >
            + Add New Teacher
          </button>
        </div>

        {error && <div className="error-banner">{error}</div>}

        {loading ? (
          <div className="loading">Loading teachers...</div>
        ) : teachers.length === 0 ? (
          <div className="empty-state">
            <p>No teachers found. Click "Add New Teacher" to create one.</p>
          </div>
        ) : (
          <div className="table-container">
            <table className="teachers-table">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Email</th>
                  <th>University</th>
                  <th>Subject</th>
                  <th>Gender</th>
                  <th>Year Joined</th>
                  <th>Phone</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                {teachers.map((teacher) => (
                  <tr key={teacher.id}>
                    <td>{`${teacher.first_name} ${teacher.last_name}`}</td>
                    <td>{teacher.email}</td>
                    <td>{teacher.university_name}</td>
                    <td>{teacher.subject}</td>
                    <td>{teacher.gender}</td>
                    <td>{teacher.year_joined}</td>
                    <td>{teacher.phone}</td>
                    <td>
                      <button
                        onClick={() => handleDelete(teacher.id)}
                        className="btn-delete"
                      >
                        Delete
                      </button>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </div>

      {showForm && (
        <TeacherForm
          onSuccess={() => {
            setShowForm(false);
            loadTeachers();
          }}
          onCancel={() => setShowForm(false)}
        />
      )}
    </div>
  );
}

export default Dashboard;
