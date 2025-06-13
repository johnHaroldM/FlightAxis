import React, { useState, useEffect } from 'react';
import {
  BellRing,
  CheckCircle,
  Clock,
  ArrowRight,
  ChevronRight,
  Calendar,
  RefreshCw,
  FileText,
  AlertCircle,
  CheckSquare,
  PlusCircle,
  User,
  Eye,
  Edit,
  Trash2,
  ChevronLeft 
} from 'lucide-react';

export default function EmployeeDashboard() {
  const [myTasks, setMyTasks] = useState([]);
  const [availableTasks, setAvailableTasks] = useState([]);
  const [taskMetrics, setTaskMetrics] = useState({
    completed: 0,
    inProgress: 0,
    upcoming: 0,
    overdue: 0
  });
  const [myInvoices, setMyInvoices] = useState([]);
  const [announcements, setAnnouncements] = useState([]);
  const [recentActivity, setRecentActivity] = useState([]);
  const [isLoading, setIsLoading] = useState(true);
  const [currentTime, setCurrentTime] = useState(new Date());
  const [filterStatus, setFilterStatus] = useState('all');
  const [showToastMessage, setShowToastMessage] = useState('');
  const [activeTab, setActiveTab] = useState('my-tasks');
  const [error, setError] = useState('');
const [userPermissions, setUserPermissions] = useState({
  isAdmin: false,
  role: '',
  permissions: []
});
const [currentPage, setCurrentPage] = useState(1);
const itemsPerPage = 3; // Adjust as needed

// Add these pagination functions
const totalPages = Math.ceil((recentActivity?.length || 0) / itemsPerPage);
const startIndex = (currentPage - 1) * itemsPerPage;
const endIndex = startIndex + itemsPerPage;
const currentItems = (recentActivity || []).slice(startIndex, endIndex);

const goToPage = (page) => {
  setCurrentPage(page);
};

const goToPrevious = () => {
  setCurrentPage(prev => Math.max(prev - 1, 1));
};

const goToNext = () => {
  setCurrentPage(prev => Math.min(prev + 1, totalPages));
};

  // Helper to ensure arrays
  const safeArray = (data) => Array.isArray(data) ? data : [];

  // Update time every minute
  useEffect(() => {
    const timer = setInterval(() => {
      setCurrentTime(new Date());
    }, 60000);
    return () => clearInterval(timer);
  }, []);

  // API helper
  const apiCall = async (url, options = {}) => {
    const token = localStorage.getItem('auth_token') || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    
    const response = await fetch(url, {
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        ...(token && { 'Authorization': `Bearer ${token}` }),
        ...(token && { 'X-CSRF-TOKEN': token }),
      },
      ...options
    });
    
    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }
    
    return await response.json();
  };

  // Fetch dashboard data
  const fetchDashboardData = async () => {
    setIsLoading(true);
    setError('');
    
    try {
      const [myTasksData, availableTasksData, invoicesData, announcementsData, activityData] = await Promise.all([
        apiCall('/employee/my-tasks'),
        apiCall('/tasks'),
        apiCall('/employee/my-invoices'),
        apiCall('/announcements'),
        apiCall('/employee/recent-activity')
      ]);

      const tasks = safeArray(myTasksData?.data);
      setMyTasks(tasks);
      setAvailableTasks(safeArray(availableTasksData?.data));
      setMyInvoices(safeArray(invoicesData?.data));
      setAnnouncements(safeArray(announcementsData?.data));
      setRecentActivity(safeArray(activityData?.data));

      // Calculate metrics
      setTaskMetrics({
        completed: tasks.filter(task => task.status === 'Completed').length,
        inProgress: tasks.filter(task => task.status === 'In Progress').length,
        upcoming: tasks.filter(task => task.status === 'Pending').length,
        overdue: tasks.filter(task => {
          const dueDate = new Date(task.due_date);
          return dueDate < new Date() && task.status !== 'Completed';
        }).length
      });

    } catch (error) {
      console.error('Error fetching dashboard data:', error);
      setError('Failed to load dashboard data. Please try again.');
    } finally {
      setIsLoading(false);
    }
  };

  useEffect(() => {
    fetchDashboardData();
  }, []);

  const showToast = (message) => {
    setShowToastMessage(message);
    setTimeout(() => setShowToastMessage(''), 3000);
  };

  const takeTask = async (taskId) => {
    try {
      setIsLoading(true);
      const response = await apiCall(`/tasks/${taskId}/take`, { method: 'POST' });
      
      if (response.success) {
        showToast('Task assigned successfully!');
        await fetchDashboardData();
        setActiveTab('my-tasks');
      } else {
        showToast(response.message || 'Failed to take task');
      }
    } catch (error) {
      console.error('Error taking task:', error);
      showToast('Error taking task. Please try again.');
    } finally {
      setIsLoading(false);
    }
  };

  const updateTaskStatus = async (taskId, newStatus) => {
    try {
      setIsLoading(true);
      const response = await apiCall(`/tasks/${taskId}/status`, {
        method: 'PATCH',
        body: JSON.stringify({ status: newStatus })
      });

      if (response.success) {
        showToast(`Task status updated to ${newStatus}`);
        await fetchDashboardData();
      } else {
        showToast(response.message || 'Failed to update task');
      }
    } catch (error) {
      console.error('Error updating task:', error);
      showToast('Error updating task. Please try again.');
    } finally {
      setIsLoading(false);
    }
  };

  const formatDate = (dateString) => {
    if (!dateString) return 'No date';
    return new Date(dateString).toLocaleDateString('en-US', { 
      month: 'short', 
      day: 'numeric',
      year: 'numeric'
    });
  };

  const getFilteredTasks = () => {
    if (filterStatus === 'all') return myTasks;
    return myTasks.filter(task => {
      const taskStatus = task.status?.toLowerCase().replace(' ', '-');
      return taskStatus === filterStatus.toLowerCase();
    });
  };

  const statusBadges = {
    'Completed': 'bg-success',
    'In Progress': 'bg-primary',
    'Pending': 'bg-secondary',
    'Cancelled': 'bg-dark'
  };

  const priorityBadges = {
    'High': 'bg-danger',
    'Medium': 'bg-warning',
    'Low': 'bg-info'
  };

  const invoiceStatusBadges = {
    'revise': 'bg-warning',
    'pending': 'bg-info',
    'draft': 'bg-secondary',
    'approved': 'bg-success'
  };
const viewTask = (taskId) => {
  // Navigate to task details page or open modal
  // Example: navigate(`/tasks/${taskId}`);
  console.log('Viewing task:', taskId);
};

const editTask = (taskId) => {
  // Navigate to edit page or open edit modal
  // Example: navigate(`/tasks/${taskId}/edit`);
  console.log('Editing task:', taskId);
};

const deleteTask = (taskId) => {
  if (window.confirm('Are you sure you want to delete this task?')) {
    // Call your delete API
    // Example: await deleteTaskAPI(taskId);
    console.log('Deleting task:', taskId);
  }
};

useEffect(() => {
  const fetchUserPermissions = async () => {
    try {
      const response = await fetch('/user/permissions');
      const data = await response.json();
      setUserPermissions(data);
    } catch (error) {
      console.error('Failed to fetch user permissions:', error);
    }
  };
  
  fetchUserPermissions();
}, []);


  return (
    <div className="min-vh-100 bg-light">
      {/* Loading Indicator */}
      {isLoading && (
        <div className="position-fixed top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center" style={{backgroundColor: 'rgba(255,255,255,0.8)', zIndex: 1040}}>
          <div className="spinner-border text-primary" role="status">
            <span className="visually-hidden">Loading...</span>
          </div>
        </div>
      )}
      
      {/* Toast Notification */}
      {showToastMessage && (
        <div className="position-fixed top-0 end-0 p-3" style={{zIndex: 1050}}>
          <div className="toast show bg-primary text-white" role="alert">
            <div className="toast-body">{showToastMessage}</div>
          </div>
        </div>
      )}

      <main className="container py-4">
        {/* Error Alert */}
        {error && (
          <div className="alert alert-danger alert-dismissible fade show" role="alert">
            {error}
            <button type="button" className="btn-close" onClick={() => setError('')}></button>
          </div>
        )}
        
       {/* Dashboard Header */}
<div className="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h2>{userPermissions.isAdmin ? 'Task Management' : 'Task Dashboard'}</h2>
    <p className="text-muted mb-0">
      {currentTime.toLocaleDateString('en-US', { 
        weekday: 'long', 
        month: 'long', 
        day: 'numeric', 
        year: 'numeric'
      })}
    </p>
  </div>

  <div className="d-flex gap-2 align-items-center">
    {userPermissions.isAdmin && (
      <a href="/tasks/create" className="btn btn-success d-flex align-items-center">
        <PlusCircle size={16} className="me-1" />
        Add Task
      </a>
    )}

    <button 
      className="btn btn-outline-primary d-flex align-items-center" 
      onClick={fetchDashboardData} 
      disabled={isLoading}
    >
      <RefreshCw size={16} className={`me-1 ${isLoading ? 'spin' : ''}`} />
      Refresh
    </button>
  </div>
</div>

        
        {/* Task Summary Cards */}
        <div className="row g-3 mb-4">
          <div className="col-md-6 col-lg-3">
            <div className="card border-start border-primary border-4">
              <div className="card-body">
                <div className="d-flex justify-content-between align-items-start">
                  <div>
                    <p className="text-muted mb-1">In Progress</p>
                    <h3 className="mb-0">{taskMetrics.inProgress}</h3>
                  </div>
                  <Clock size={24} className="text-primary" />
                </div>
              </div>
            </div>
          </div>
          
          <div className="col-md-6 col-lg-3">
            <div className="card border-start border-success border-4">
              <div className="card-body">
                <div className="d-flex justify-content-between align-items-start">
                  <div>
                    <p className="text-muted mb-1">Completed</p>
                    <h3 className="mb-0">{taskMetrics.completed}</h3>
                  </div>
                  <CheckCircle size={24} className="text-success" />
                </div>
              </div>
            </div>
          </div>
          
          <div className="col-md-6 col-lg-3">
            <div className="card border-start border-secondary border-4">
              <div className="card-body">
                <div className="d-flex justify-content-between align-items-start">
                  <div>
                    <p className="text-muted mb-1">Pending</p>
                    <h3 className="mb-0">{taskMetrics.upcoming}</h3>
                  </div>
                  <Calendar size={24} className="text-secondary" />
                </div>
              </div>
            </div>
          </div>
          
          <div className="col-md-6 col-lg-3">
            <div className="card border-start border-danger border-4">
              <div className="card-body">
                <div className="d-flex justify-content-between align-items-start">
                  <div>
                    <p className="text-muted mb-1">Overdue</p>
                    <h3 className="mb-0">{taskMetrics.overdue}</h3>
                  </div>
                  <AlertCircle size={24} className="text-danger" />
                </div>
              </div>
            </div>
          </div>
        </div>
        
     {/* Tasks Section */}
<div className="row g-4 mb-4">
  <div className="col-lg-8">
    <div className="card">
      <div className="card-body">
        {/* Task Tabs */}
        <ul className="nav nav-tabs mb-3">
          <li className="nav-item">
            <button 
              className={`nav-link ${activeTab === 'my-tasks' ? 'active' : ''}`}
              onClick={() => setActiveTab('my-tasks')}
            >
              <User size={16} className="me-1" />
              My Tasks ({myTasks.length})
            </button>
          </li>
          <li className="nav-item">
            <button 
              className={`nav-link ${activeTab === 'available-tasks' ? 'active' : ''}`}
              onClick={() => setActiveTab('available-tasks')}
            >
              <PlusCircle size={16} className="me-1" />
              Available Tasks ({availableTasks.length})
            </button>
          </li>
        </ul>

        {/* My Tasks Tab */}
        {activeTab === 'my-tasks' && (
          <div>
            <div className="d-flex justify-content-between align-items-center mb-3">
              <h5 className="mb-0">My Assigned Tasks</h5>
            </div>
            
            {/* Filter Buttons */}
            <div className="btn-group mb-3" role="group">
              {['all', 'in-progress', 'pending', 'completed'].map(status => (
                <button 
                  key={status}
                  type="button" 
                  className={`btn btn-sm ${filterStatus === status ? 'btn-primary' : 'btn-outline-primary'}`}
                  onClick={() => setFilterStatus(status)}
                >
                  {status.charAt(0).toUpperCase() + status.slice(1).replace('-', ' ')}
                </button>
              ))}
            </div>
            
            {/* Tasks Table or Empty State */}
            <div style={{ minHeight: '200px' }}>
              {getFilteredTasks().length > 0 ? (
                <div className="table-responsive">
                  <table className="table table-hover">
                    <thead>
                      <tr>
                        <th>Task</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Priority</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      {getFilteredTasks().map((task) => (
                        <tr key={task.id}>
                          <td>
                            <div className="fw-medium">{task.title}</div>
                            {task.description && (
                              <div className="small text-muted">{task.description.substring(0, 50)}...</div>
                            )}
                          </td>
                          <td>
                            <span className={`badge ${statusBadges[task.status] || 'bg-secondary'}`}>
                              {task.status}
                            </span>
                          </td>
                          <td>{formatDate(task.due_date)}</td>
                          <td>
                            <span className={`badge ${priorityBadges[task.priority] || 'bg-secondary'}`}>
                              {task.priority || 'Medium'}
                            </span>
                          </td>
                          <td>
                            <div className="btn-group">
                              {/* Existing task status buttons */}
                              {task.status !== 'Completed' && (
                                <button 
                                  className="btn btn-sm btn-success"
                                  onClick={() => updateTaskStatus(task.id, 'Completed')}
                                >
                                  <CheckSquare size={16} />
                                </button>
                              )}
                              {task.status === 'Pending' && (
                                <button 
                                  className="btn btn-sm btn-primary"
                                  onClick={() => updateTaskStatus(task.id, 'In Progress')}
                                >
                                  Start
                                </button>
                              )}
                             
                                <div className="d-flex justify-content-center gap-2">
                                  <a
                                    href={`/task/show/${task.id}`}
                                    className="btn btn-sm btn-outline-primary"
                                    title="View Details"
                                  >
                                    <Eye size={16} />
                                  </a>
                                </div>
                                                    
                            </div>
                          </td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                </div>
              ) : (
                <div className="alert alert-info">
                  {filterStatus === 'all' 
                    ? 'You have no assigned tasks.' 
                    : `No tasks found with status: ${filterStatus.replace('-', ' ')}`
                  }
                </div>
              )}
            </div>
          </div>
        )}

        {/* Available Tasks Tab */}
        {activeTab === 'available-tasks' && (
          <div>
            <div className="d-flex justify-content-between align-items-center mb-3">
              <h5 className="mb-0">Available Tasks</h5>
            </div>
            
            <div style={{ minHeight: '200px' }}>
              {availableTasks.length > 0 ? (
                <div className="table-responsive">
                  <table className="table table-hover">
                    <thead>
                      <tr>
                        <th>Task</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Priority</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      {availableTasks.map((task) => (
                        <tr key={task.id}>
                          <td>
                            <div className="fw-medium">{task.title}</div>
                            {task.description && (
                              <div className="small text-muted">{task.description.substring(0, 50)}...</div>
                            )}
                          </td>
                          <td>
                            <span className={`badge ${statusBadges[task.status] || 'bg-secondary'}`}>
                              {task.status}
                            </span>
                          </td>
                          <td>{formatDate(task.due_date)}</td>
                          <td>
                            <span className={`badge ${priorityBadges[task.priority] || 'bg-secondary'}`}>
                              {task.priority || 'Medium'}
                            </span>
                          </td>
                          <td>
                            <div className="btn-group">
                              <button 
                                className="btn btn-sm btn-primary"
                                onClick={() => takeTask(task.id)}
                                disabled={isLoading}
                              >
                                Take
                              </button>
                               <a
                                      href={`/task/show/${task.id}`}
                                      className="btn btn-sm btn-outline-primary"
                                      title="View Details"
                                    >
                                      <Eye size={16} />
                                    </a>
                              
                             {userPermissions.isAdmin && (
                                  <div className="d-flex justify-content-center gap-2">
                                    <a
                                      href={`/tasks/${task.id}/edit`}
                                      className="btn btn-sm btn-outline-warning"
                                      title="Edit Task"
                                    >
                                      <Edit size={16} />
                                    </a>
                                    <form
                                      action={`/tasks/${task.id}`}
                                      method="POST"
                                      onSubmit={(e) => {
                                        if (!confirm('Are you sure you want to delete this task?')) {
                                          e.preventDefault();
                                        }
                                      }}
                                    >
                                      <input type="hidden" name="_method" value="DELETE" />
                                      <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]').getAttribute('content')} />
                                      <button
                                        type="submit"
                                        className="btn btn-sm btn-outline-danger"
                                        title="Delete Task"
                                      >
                                        <Trash2 size={16} />
                                      </button>
                                    </form>
                                  </div>
                                )}
                            </div>
                          </td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                </div>
              ) : (
                <div className="alert alert-info">
                  No tasks available to take at the moment.
                </div>
              )}
            </div>
          </div>
        )}
      </div>
    </div>
  </div>

          {/* Announcements */}
          <div className="col-lg-4">
            <div className="card">
              <div className="card-body">
                <div className="d-flex justify-content-between align-items-center mb-3">
                  <h5 className="mb-0">Announcements</h5>
                  <button className="btn btn-outline-primary btn-sm">
                    View All <ChevronRight size={16} />
                  </button>
                </div>

                <div style={{ minHeight: '200px' }}>
                  {announcements.length > 0 ? (
                    <div>
                      {announcements.map((announcement) => (
                        <div key={announcement.id} className="card mb-2 border-start border-info border-3">
                          <div className="card-body py-2 px-3">
                            <div className="d-flex justify-content-between align-items-center mb-1">
                              <h6 className="mb-0">{announcement.title}</h6>
                              <small className="text-muted">{formatDate(announcement.created_at)}</small>
                            </div>
                            <p className="small mb-0">{announcement.content}</p>
                          </div>
                        </div>
                      ))}
                    </div>
                  ) : (
                    <div className="alert alert-info">
                      No current announcements.
                    </div>
                  )}
                </div>
              </div>
            </div>
          </div>
        </div>
        
        {/* My Invoices & Recent Activity */}
        <div className="row g-4">
          {/* My Invoices */}
          <div className="col-lg-7">
            <div className="card">
              <div className="card-body">
                <div className="d-flex justify-content-between align-items-center mb-3">
                  <h5 className="mb-0">My Assigned Invoices</h5>
                  <button className="btn btn-outline-primary btn-sm">
                    View All <ChevronRight size={16} />
                  </button>
                </div>
                
                <div style={{ minHeight: '200px' }}>
                  {myInvoices.length > 0 ? (
                    <div className="table-responsive">
                      <table className="table table-hover">
                        <thead>
                          <tr>
                            <th>Invoice #</th>
                            <th>Client</th>
                            <th>Status</th>
                            <th>Due Date</th>
                            {/*<th>Action</th>*/}
                          </tr>
                        </thead>
                        <tbody>
                          {myInvoices.map((invoice) => (
                            <tr key={invoice.id}>
                              <td>{invoice.invoice_no || `INV-${invoice.invoice_no}`}</td>
                              <td>{invoice.client?.client_name || 'N/A'}</td>
                            <td>
                                <span className={`badge ${invoiceStatusBadges[invoice.status] || 'bg-secondary'}`}>
                                  {invoice.status 
                                    ? invoice.status.charAt(0).toUpperCase() + invoice.status.slice(1)
                                    : 'Unknown'
                                  }
                                </span>
                              </td>
                              <td>{formatDate(invoice.due_date)}</td>
                              {/* 
<td>
  <button 
    className="btn btn-sm btn-primary" 
    onClick={() => showToast(`Opening invoice ${invoice.id}`)}
  >
    Process
  </button>
</td> 
*/}

                            </tr>
                          ))}
                        </tbody>
                      </table>
                    </div>
                  ) : (
                    <div className="alert alert-info">
                      You have no invoices assigned to you.
                    </div>
                  )}
                </div>
              </div>
            </div>
          </div>
          
          {/* Recent Activity */}
          <div className="col-lg-5">
  <div className="card">
    <div className="card-body">
      <div className="d-flex justify-content-between align-items-center mb-3">
        <h5 className="mb-0">Recent Activity</h5>
        <button className="btn btn-outline-primary btn-sm">
          View All <ChevronRight size={16} />
        </button>
      </div>
      
      {/* Fixed height container with flex layout */}
      <div className="d-flex flex-column" style={{ height: '400px' }}>
        {/* Content area that grows to fill available space */}
        <div className="flex-grow-1 overflow-auto">
          {(recentActivity?.length || 0) > 0 ? (
            <div>
              {/* Activity Items - use currentItems instead of recentActivity */}
              {currentItems.map((activity) => (
                <div key={activity.id} className="d-flex mb-3">
                  <div className="me-3">
                    <div className="bg-light rounded-circle p-2 d-flex justify-content-center align-items-center" style={{width: '40px', height: '40px'}}>
                      {activity.type === 'invoice' && <FileText size={16} className="text-primary" />}
                      {activity.type === 'task' && <CheckSquare size={16} className="text-success" />}
                      {activity.type === 'comment' && <BellRing size={16} className="text-warning" />}
                    </div>
                  </div>
                  <div>
                    <p className="mb-0">
                      <span className="fw-medium">{activity.title}</span>
                      {' '}
                      {activity.description}
                    </p>
                    <small className="text-muted">{formatDate(activity.created_at)}</small>
                  </div>
                </div>
              ))}
            </div>
          ) : (
            <div className="alert alert-info">
              No recent activity.
            </div>
          )}
        </div>

        {/* Fixed pagination area at bottom */}
        {totalPages > 1 && (
          <div className="border-top pt-3 mt-auto">
            <div className="d-flex justify-content-between align-items-center">
              <div>
                <small className="text-muted">
                  Showing {startIndex + 1}-{Math.min(endIndex, recentActivity?.length || 0)} of {recentActivity?.length || 0}
                </small>
              </div>
              
              <div className="d-flex gap-1">
                {/* Previous Button */}
                <button 
                  className="btn btn-outline-secondary btn-sm"
                  onClick={goToPrevious}
                  disabled={currentPage === 1}
                >
                  <ChevronLeft size={14} />
                </button>
                
                {/* Page Numbers */}
                {Array.from({ length: totalPages }, (_, i) => i + 1).map(page => (
                  <button
                    key={page}
                    className={`btn btn-sm ${currentPage === page ? 'btn-primary' : 'btn-outline-secondary'}`}
                    onClick={() => goToPage(page)}
                  >
                    {page}
                  </button>
                ))}
                
                {/* Next Button */}
                <button 
                  className="btn btn-outline-secondary btn-sm"
                  onClick={goToNext}
                  disabled={currentPage === totalPages}
                >
                  <ChevronRight size={14} />
                </button>
              </div>
            </div>
          </div>
        )}
      </div>
    </div>
  </div>
</div>
        </div>
      </main>

      <style jsx>{`
        .spin {
          animation: spin 1s linear infinite;
        }

        @keyframes spin {
          from { transform: rotate(0deg); }
          to { transform: rotate(360deg); }
        }

        .card {
          border: 1px solid #dee2e6;
          box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
      `}</style>
    </div>
  );
}