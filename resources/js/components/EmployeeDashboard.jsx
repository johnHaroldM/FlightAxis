import React, { useState, useEffect } from 'react';
import { BellRing, CheckCircle, Clock, Filter, ArrowRight, ChevronRight, Calendar, RefreshCw, FileText, AlertCircle, CheckSquare, PlusCircle } from 'lucide-react';

export default function EmployeeDashboard() {
  // State for employee dashboard data
  const [myTasks, setMyTasks] = useState([]);
  const [taskMetrics, setTaskMetrics] = useState({
    completed: 0,
    inProgress: 0,
    upcoming: 0,
    overdue: 0
  });
  const [myInvoices, setMyInvoices] = useState([]);
  const [announcements, setAnnouncements] = useState([]);
  const [recentActivity, setRecentActivity] = useState([]);
  const [notifications, setNotifications] = useState(0);
  const [isLoading, setIsLoading] = useState(true);
  const [currentTime, setCurrentTime] = useState(new Date());
  const [filterStatus, setFilterStatus] = useState('all');
  const [showToastMessage, setShowToastMessage] = useState('');

  // Update time every second
  useEffect(() => {
    const timer = setInterval(() => {
      setCurrentTime(new Date());
    }, 1000);

    return () => clearInterval(timer);
  }, []);

  // Fetch employee dashboard data
  useEffect(() => {
    fetchDashboardData();
    
    // Set up a periodic refresh every 5 minutes
    const refreshInterval = setInterval(() => {
      fetchDashboardData();
    }, 300000); // 5 minutes
    
    return () => clearInterval(refreshInterval);
  }, [filterStatus]);

  const fetchDashboardData = async () => {
    setIsLoading(true);
    try {
      // Simulate API call with timeout
      setTimeout(() => {
        // Mock data for employee dashboard
        const mockTasks = [
          { id: 'TSK-1234', title: 'Review invoice draft for ABC Corp', status: 'in-progress', dueDate: '2025-04-24', priority: 'high' },
          { id: 'TSK-1235', title: 'Update client information for XYZ Ltd', status: 'pending', dueDate: '2025-04-23', priority: 'medium' },
          { id: 'TSK-1236', title: 'Prepare invoice for Tech Solutions Inc', status: 'in-progress', dueDate: '2025-04-25', priority: 'high' },
          { id: 'TSK-1237', title: 'Submit expense report', status: 'completed', dueDate: '2025-04-20', priority: 'low' },
          { id: 'TSK-1238', title: 'Schedule client call with Johnson Inc', status: 'pending', dueDate: '2025-04-26', priority: 'medium' }
        ];
        
        const mockInvoices = [
          { id: 'INV-4321', client: 'ABC Corp', status: 'revise', dueDate: '2025-04-24', assignedDate: '2025-04-21' },
          { id: 'INV-4322', client: 'XYZ Ltd', status: 'pending', dueDate: '2025-04-26', assignedDate: '2025-04-22' },
          { id: 'INV-4323', client: 'Tech Solutions Inc', status: 'draft', dueDate: '2025-04-25', assignedDate: '2025-04-20' }
        ];
        
        const mockAnnouncements = [
          { id: 1, title: 'New Invoice Template Available', date: '2025-04-21', content: 'Please use the new invoice template for all clients starting this week.' },
          { id: 2, title: 'Team Meeting', date: '2025-04-23', content: 'Reminder: Team meeting this Wednesday at 10:00 AM.' }
        ];
        
        const mockActivity = [
          { id: 1, type: 'invoice', action: 'assigned', item: 'INV-4321', time: '1 hour ago' },
          { id: 2, type: 'task', action: 'completed', item: 'TSK-1230', time: '3 hours ago' },
          { id: 3, type: 'comment', action: 'received', item: 'INV-4310', time: '5 hours ago' }
        ];
        
        // Filter tasks based on selected status
        const filteredTasks = filterStatus === 'all' 
          ? mockTasks 
          : mockTasks.filter(task => task.status === filterStatus);
        
        // Set state with mock data
        setMyTasks(filteredTasks);
        setMyInvoices(mockInvoices);
        setAnnouncements(mockAnnouncements);
        setRecentActivity(mockActivity);
        
        // Update task metrics
        setTaskMetrics({
          completed: mockTasks.filter(task => task.status === 'completed').length,
          inProgress: mockTasks.filter(task => task.status === 'in-progress').length,
          upcoming: mockTasks.filter(task => task.status === 'pending').length,
          overdue: mockTasks.filter(task => new Date(task.dueDate) < new Date() && task.status !== 'completed').length
        });
        
        setIsLoading(false);
      }, 800);
    } catch (error) {
      console.error('Error fetching dashboard data:', error);
      setIsLoading(false);
    }
  };

  const refreshData = () => {
    fetchDashboardData();
  };

  const handleStatusFilter = (status) => {
    setFilterStatus(status);
  };

  const showToast = (message) => {
    setShowToastMessage(message);
    setTimeout(() => setShowToastMessage(''), 3000);
  };
  
  // Task priority badges
  const priorityBadges = {
    'high': 'bg-danger',
    'medium': 'bg-warning',
    'low': 'bg-info'
  };
  
  // Task status badges
  const statusBadges = {
    'completed': 'bg-success',
    'in-progress': 'bg-primary',
    'pending': 'bg-secondary',
    'overdue': 'bg-danger'
  };
  
  // Invoice status badges
  const invoiceStatusBadges = {
    'revise': 'bg-warning',
    'pending': 'bg-info',
    'draft': 'bg-secondary',
    'approved': 'bg-success'
  };

  // Helper function to format dates
  const formatDate = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
      month: 'short', 
      day: 'numeric'
    });
  };
  
  // Format status for display
  const formatStatus = (status) => {
    return status.split('-').map(word => 
      word.charAt(0).toUpperCase() + word.slice(1)
    ).join(' ');
  };

  // Section header with navigation
  const SectionHeader = ({ title, actionText, onAction }) => (
    <div className="d-flex justify-content-between align-items-center mb-3">
      <h5 className="card-title mb-0">{title}</h5>
      {actionText && (
        <button 
          className="btn btn-outline-primary btn-sm d-flex align-items-center" 
          onClick={onAction}
        >
          {actionText} <ChevronRight size={16} className="ms-1" />
        </button>
      )}
    </div>
  );

  return (
    <div className="d-flex flex-column min-vh-100 bg-light">
      {/* Main Content */}
      <main className="container py-4 flex-grow-1">
        {/* Loading Indicator */}
        {isLoading && (
          <div className="position-fixed top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center" style={{backgroundColor: 'rgba(255,255,255,0.7)', zIndex: 1040}}>
            <div className="spinner-border text-primary" role="status">
              <span className="visually-hidden">Loading...</span>
            </div>
          </div>
        )}
        
        {/* Toast Notification */}
        {showToastMessage && (
          <div className="position-fixed top-0 end-0 p-3" style={{zIndex: 1050}}>
            <div className="toast show bg-primary text-white" role="alert" aria-live="assertive" aria-atomic="true">
              <div className="toast-body">
                {showToastMessage}
              </div>
            </div>
          </div>
        )}
        
        {/* Dashboard Header */}
        <div className="d-flex justify-content-between align-items-center mb-4">
          <div>
            <h2>My Dashboard</h2>
            <p className="text-muted small mb-0">
              {currentTime.toLocaleDateString('en-US', { 
                weekday: 'long', 
                month: 'long', 
                day: 'numeric', 
                year: 'numeric'
              })}
            </p>
          </div>
          <button 
            className="btn btn-outline-primary d-flex align-items-center" 
            onClick={refreshData} 
            disabled={isLoading}
          >
            <RefreshCw size={16} className={`me-1 ${isLoading ? 'animate__animated animate__spin' : ''}`} />
            Refresh
          </button>
        </div>
        
        {/* Task Summary Cards */}
        <div className="row g-4 mb-4">
          <div className="col-md-6 col-lg-3">
            <div className="card shadow-sm h-100 border-start border-primary border-4">
              <div className="card-body">
                <div className="d-flex justify-content-between align-items-start">
                  <div>
                    <p className="text-muted small mb-1">In Progress</p>
                    <p className="display-6 fw-bold text-dark mb-0">
                      {taskMetrics.inProgress}
                    </p>
                  </div>
                  <div className="bg-primary bg-opacity-10 p-2 rounded-circle">
                    <Clock size={20} className="text-primary" />
                  </div>
                </div>
                <div className="mt-2 d-flex align-items-center small">
                  <span className="text-muted">Tasks currently in progress</span>
                </div>
              </div>
            </div>
          </div>
          
          <div className="col-md-6 col-lg-3">
            <div className="card shadow-sm h-100 border-start border-success border-4">
              <div className="card-body">
                <div className="d-flex justify-content-between align-items-start">
                  <div>
                    <p className="text-muted small mb-1">Completed</p>
                    <p className="display-6 fw-bold text-dark mb-0">{taskMetrics.completed}</p>
                  </div>
                  <div className="bg-success bg-opacity-10 p-2 rounded-circle">
                    <CheckCircle size={20} className="text-success" />
                  </div>
                </div>
                <div className="mt-2 d-flex align-items-center small">
                  <span className="text-muted">Tasks completed this week</span>
                </div>
              </div>
            </div>
          </div>
          
          <div className="col-md-6 col-lg-3">
            <div className="card shadow-sm h-100 border-start border-secondary border-4">
              <div className="card-body">
                <div className="d-flex justify-content-between align-items-start">
                  <div>
                    <p className="text-muted small mb-1">Upcoming</p>
                    <p className="display-6 fw-bold text-dark mb-0">{taskMetrics.upcoming}</p>
                  </div>
                  <div className="bg-secondary bg-opacity-10 p-2 rounded-circle">
                    <Calendar size={20} className="text-secondary" />
                  </div>
                </div>
                <div className="mt-2 d-flex align-items-center small">
                  <span className="text-muted">Tasks on your schedule</span>
                </div>
              </div>
            </div>
          </div>
          
          <div className="col-md-6 col-lg-3">
            <div className="card shadow-sm h-100 border-start border-danger border-4">
              <div className="card-body">
                <div className="d-flex justify-content-between align-items-start">
                  <div>
                    <p className="text-muted small mb-1">Overdue</p>
                    <p className="display-6 fw-bold text-dark mb-0">{taskMetrics.overdue}</p>
                  </div>
                  <div className="bg-danger bg-opacity-10 p-2 rounded-circle">
                    <AlertCircle size={20} className="text-danger" />
                  </div>
                </div>
                <div className="mt-2 d-flex align-items-center small">
                  <span className="text-muted">Tasks past their due date</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        {/* My Tasks & Announcements */}
        <div className="row g-4 mb-4">
          {/* My Tasks */}
          <div className="col-lg-8">
            <div className="card shadow-sm h-100">
              <div className="card-body">
                <SectionHeader 
                  title="My Tasks" 
                  actionText="View All Tasks"
                  onAction={() => showToast('Navigating to All Tasks page')}
                />
                
                <div className="d-flex mb-3 gap-2">
                  <div className="btn-group" role="group" aria-label="Task status filter">
                    <button 
                      type="button" 
                      className={`btn btn-sm ${filterStatus === 'all' ? 'btn-primary' : 'btn-outline-primary'}`}
                      onClick={() => handleStatusFilter('all')}
                    >
                      All
                    </button>
                    <button 
                      type="button" 
                      className={`btn btn-sm ${filterStatus === 'in-progress' ? 'btn-primary' : 'btn-outline-primary'}`}
                      onClick={() => handleStatusFilter('in-progress')}
                    >
                      In Progress
                    </button>
                    <button 
                      type="button" 
                      className={`btn btn-sm ${filterStatus === 'pending' ? 'btn-primary' : 'btn-outline-primary'}`}
                      onClick={() => handleStatusFilter('pending')}
                    >
                      Pending
                    </button>
                    <button 
                      type="button" 
                      className={`btn btn-sm ${filterStatus === 'completed' ? 'btn-primary' : 'btn-outline-primary'}`}
                      onClick={() => handleStatusFilter('completed')}
                    >
                      Completed
                    </button>
                  </div>
                  
                  <button className="btn btn-sm btn-light">
                    <Filter size={16} />
                  </button>
                </div>
                
                {myTasks.length > 0 ? (
                  <div className="table-responsive">
                    <table className="table table-hover align-middle">
                      <thead className="table-light">
                        <tr>
                          <th>Task</th>
                          <th>Status</th>
                          <th>Due Date</th>
                          <th>Priority</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        {myTasks.map((task, index) => (
                          <tr key={index}>
                            <td>
                              <div className="d-flex align-items-center">
                                <div className="form-check me-2">
                                  <input 
                                    className="form-check-input" 
                                    type="checkbox" 
                                    checked={task.status === 'completed'} 
                                    onChange={() => {}}
                                  />
                                </div>
                                <div>
                                  <div className="fw-medium">{task.title}</div>
                                  <div className="small text-muted">{task.id}</div>
                                </div>
                              </div>
                            </td>
                            <td>
                              <span className={`badge ${statusBadges[task.status]}`}>
                                {formatStatus(task.status)}
                              </span>
                            </td>
                            <td>
                              <div className={`${new Date(task.dueDate) < new Date() && task.status !== 'completed' ? 'text-danger fw-bold' : ''}`}>
                                {formatDate(task.dueDate)}
                              </div>
                            </td>
                            <td>
                              <span className={`badge ${priorityBadges[task.priority]}`}>
                                {task.priority.charAt(0).toUpperCase() + task.priority.slice(1)}
                              </span>
                            </td>
                            <td>
                              <div className="btn-group" role="group">
                                <button 
                                  className="btn btn-sm btn-outline-primary" 
                                  onClick={() => showToast(`Opening task ${task.id}`)}
                                >
                                  Open
                                </button>
                                <button 
                                  className="btn btn-sm btn-light"
                                  onClick={() => showToast(`Task ${task.id} marked as completed`)}
                                >
                                  <CheckSquare size={16} />
                                </button>
                              </div>
                            </td>
                          </tr>
                        ))}
                      </tbody>
                    </table>
                  </div>
                ) : (
                  <div className="alert alert-info">
                    No tasks found matching your current filter.
                  </div>
                )}
                
                <div className="text-center mt-3">
                  <button 
                    className="btn btn-primary d-flex align-items-center mx-auto"
                    onClick={() => showToast('Creating new task')}
                  >
                    <PlusCircle size={16} className="me-1" />
                    Add New Task
                  </button>
                </div>
              </div>
            </div>
          </div>
          
          {/* Announcements */}
          <div className="col-lg-4">
            <div className="card shadow-sm h-100">
              <div className="card-body">
                <SectionHeader 
                  title="Announcements" 
                  actionText="View All"
                  onAction={() => showToast('Navigating to Announcements page')} 
                />
                
                {announcements.length > 0 ? (
                  <div>
                    {announcements.map((announcement, index) => (
                      <div key={index} className="card mb-3 border-start border-info border-4">
                        <div className="card-body py-2 px-3">
                          <div className="d-flex justify-content-between align-items-center mb-1">
                            <h6 className="mb-0">{announcement.title}</h6>
                            <span className="badge bg-light text-dark">{announcement.date}</span>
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
        
        {/* My Invoices & Recent Activity */}
        <div className="row g-4">
          {/* My Invoices */}
          <div className="col-lg-7">
            <div className="card shadow-sm h-100">
              <div className="card-body">
                <SectionHeader 
                  title="My Assigned Invoices" 
                  actionText="View All Invoices"
                  onAction={() => showToast('Navigating to All Invoices page')}
                />
                
                {myInvoices.length > 0 ? (
                  <div className="table-responsive">
                    <table className="table table-hover align-middle">
                      <thead className="table-light">
                        <tr>
                          <th>Invoice #</th>
                          <th>Client</th>
                          <th>Status</th>
                          <th>Due Date</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        {myInvoices.map((invoice, index) => (
                          <tr key={index}>
                            <td className="fw-medium">{invoice.id}</td>
                            <td>{invoice.client}</td>
                            <td>
                              <span className={`badge ${invoiceStatusBadges[invoice.status]}`}>
                                {invoice.status.charAt(0).toUpperCase() + invoice.status.slice(1)}
                              </span>
                            </td>
                            <td>
                              <div className={`${new Date(invoice.dueDate) < new Date() ? 'text-danger fw-bold' : ''}`}>
                                {formatDate(invoice.dueDate)}
                              </div>
                              <div className="small text-muted">
                                Assigned: {formatDate(invoice.assignedDate)}
                              </div>
                            </td>
                            <td>
                              <button 
                                className="btn btn-sm btn-primary" 
                                onClick={() => showToast(`Opening invoice ${invoice.id}`)}
                              >
                                Process
                              </button>
                            </td>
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
          
          {/* Recent Activity */}
          <div className="col-lg-5">
            <div className="card shadow-sm h-100">
              <div className="card-body">
                <SectionHeader 
                  title="Recent Activity" 
                  actionText="View All"
                  onAction={() => showToast('Navigating to Activity Log page')}
                />
                
                {recentActivity.length > 0 ? (
                  <div className="timeline">
                    {recentActivity.map((activity, index) => (
                      <div key={index} className="d-flex mb-3">
                        <div className="me-3">
                          <div className="timeline-icon bg-light rounded-circle p-2 d-flex justify-content-center align-items-center">
                            {activity.type === 'invoice' && <FileText size={16} className="text-primary" />}
                            {activity.type === 'task' && <CheckSquare size={16} className="text-success" />}
                            {activity.type === 'comment' && <BellRing size={16} className="text-warning" />}
                          </div>
                        </div>
                        <div>
                          <div className="timeline-content">
                            <p className="mb-0">
                              <span className="fw-medium">{activity.item}</span>
                              {' '}
                              {activity.action === 'assigned' && 'was assigned to you'}
                              {activity.action === 'completed' && 'was marked as completed'}
                              {activity.action === 'received' && 'received a new comment'}
                            </p>
                            <p className="text-muted small mb-0">{activity.time}</p>
                          </div>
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
            </div>
          </div>
        </div>
        
        {/* CSS for timeline */}
        <style jsx>{`
          .timeline-icon {
            width: 36px;
            height: 36px;
          }
          
          .timeline::before {
            content: '';
            position: absolute;
            left: 18px;
            top: 0;
            height: 100%;
            width: 2px;
            background: #e9ecef;
          }
        `}</style>
      </main>
    </div>
  );
}