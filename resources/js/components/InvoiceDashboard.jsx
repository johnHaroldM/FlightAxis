import React, { useState, useEffect } from 'react';
import ClientStatusChart from './ClientStatusChart';
import { 
  LineChart, Line, BarChart, Bar, PieChart, Pie, Cell,
  XAxis, YAxis, CartesianGrid, Tooltip, Legend, ResponsiveContainer 
} from 'recharts';
import { BellRing, Briefcase, DollarSign, Clock, ArrowUp, ArrowDown, UserPlus, Filter, Calendar, RefreshCw, ArrowRight, ChevronRight } from 'lucide-react';

export default function InvoiceDashboard() {
  // State for all dashboard data
  const [revenueData, setRevenueData] = useState([]);
  const [overdueInvoices, setOverdueInvoices] = useState([]);
  const [categoryData, setCategoryData] = useState([]);
  const [topClients, setTopClients] = useState([]);
  const [recentInvoices, setRecentInvoices] = useState([]);
  const [notifications, setNotifications] = useState(0);
  const [isLoading, setIsLoading] = useState(true);
  const [clients, setClients] = useState([]);
  const [selectedClient, setSelectedClient] = useState(null);
  const [statusData, setStatusData] = useState([]);
  const [isChartLoading, setIsChartLoading] = useState(false);
  const [currentTime, setCurrentTime] = useState(new Date());
  const [dashboardMetrics, setDashboardMetrics] = useState({
    totalRevenue: 0,
    totalOverdue: 0,
    avgInvoiceValue: 0,
    activeClients: 0,
    yearOnYearGrowth: 0,
    monthOnMonthGrowth: 0,
    newClientsThisMonth: 0,
    lastUpdated: null
  });
  const [timeframeFilter, setTimeframeFilter] = useState('year');
  const [selectedYear, setSelectedYear] = useState(new Date().getFullYear());
const [dropdownOpen, setDropdownOpen] = useState(false);
  // Update time every second
  useEffect(() => {
    const timer = setInterval(() => {
      setCurrentTime(new Date());
    }, 1000);

    return () => clearInterval(timer);
  }, []);

  // Fetch all dashboard data
  useEffect(() => {
    fetchDashboardData();
    
    // Set up a periodic refresh every 5 minutes
    const refreshInterval = setInterval(() => {
      fetchDashboardData();
    }, 300000); // 5 minutes
    
    return () => clearInterval(refreshInterval);
  }, [timeframeFilter, selectedYear]);

  const fetchDashboardData = async () => {
    setIsLoading(true);
    try {
      // Using your provided route with query parameters for filtering
      const response = await fetch(`/dashboard/all?timeframe=${timeframeFilter}&year=${selectedYear}`);
      if (!response.ok) {
        throw new Error('Failed to fetch dashboard data');
      }
      
      const data = await response.json();
      
      // Handle the nested structure from backend
      if (data.revenueData && data.revenueData.monthly_data) {
        // Use the monthly_data array for the chart
        setRevenueData(data.revenueData.monthly_data);
        
        // Use the totals from the backend for dashboard metrics
        const totals = data.revenueData.totals || {};
        
        // Update metrics using backend totals and other data
        setDashboardMetrics(prevMetrics => ({
          ...prevMetrics,
          totalRevenue: totals.revenue || 0,
          totalOverdue: data.overdueInvoices?.reduce((sum, invoice) => sum + (invoice.amount || 0), 0) || 0,
          avgInvoiceValue: data.metrics?.avgInvoiceValue || 0,
          activeClients: data.metrics?.activeClients || 0,
          yearOnYearGrowth: data.metrics?.yearOnYearGrowth || 0,
          monthOnMonthGrowth: data.metrics?.monthOnMonthGrowth || 0,
          newClientsThisMonth: data.metrics?.newClientsThisMonth || 0,
          lastUpdated: new Date()
        }));
      } else {
        // Fallback to the old structure if necessary
        setRevenueData(data.revenueData || []);
        
        // Calculate metrics manually if no totals provided
        const calculateSum = arr => arr.reduce((acc, val) => acc + val, 0);
        
        // Calculate total revenue from revenue data
        const totalRevenue = calculateSum((data.revenueData || []).map(item => item.revenue || 0));
        
        // Calculate total overdue from overdue invoices
        const totalOverdue = calculateSum((data.overdueInvoices || []).map(invoice => invoice.amount || 0));
        
        // Calculate average invoice value if recentInvoices exists and has items
        const avgInvoiceValue = data.recentInvoices && data.recentInvoices.length > 0 
          ? calculateSum(data.recentInvoices.map(invoice => invoice.amount || 0)) / data.recentInvoices.length
          : 0;
        
        // Set dashboard metrics with calculated values
        setDashboardMetrics({
          totalRevenue,
          totalOverdue,
          avgInvoiceValue,
          activeClients: data.topClients?.length || 0,
          yearOnYearGrowth: data.metrics?.yearOnYearGrowth || 0,
          monthOnMonthGrowth: data.metrics?.monthOnMonthGrowth || 0,
          newClientsThisMonth: data.metrics?.newClientsThisMonth || 0,
          lastUpdated: new Date()
        });
      }
      
      // Update all other state with fetched data
      setOverdueInvoices(data.overdueInvoices || []);
      setCategoryData(data.categoryData || []);
      setTopClients(data.topClients || []);
      setRecentInvoices(data.recentInvoices || []);
      
    } catch (error) {
      console.error('Error fetching dashboard data:', error);
      showToast(`Error loading dashboard data: ${error.message}`);
    } finally {
      setIsLoading(false);
    }
  };

  const refreshData = () => {
    fetchDashboardData();
  };
const fetchRevenueData = async (year) => {
  setLoading(true);
  try {
    const response = await fetch(`/dashboard/revenue?year=${year}&timeframe=year`);
    const data = await response.json();
    setRevenueData(data.monthly_data || []);
  } catch (error) {
    console.error('Error fetching revenue data:', error);
    setRevenueData([]);
  } finally {
    setLoading(false);
  }
};

const handleYearChange = (year) => {
  setSelectedYear(year);
  fetchRevenueData(year);
};
// Load data on component mount
useEffect(() => {
  fetchRevenueData(selectedYear);
}, []);
  const handleTimeframeChange = (timeframe) => {
    // Map frontend friendly names to backend expected values
    const timeframeMapping = {
      'yearly': 'year',
      'quarterly': 'quarter',
      'monthly': 'month'
    };
    
    // Use the mapped value or the original if not found
    const backendTimeframe = timeframeMapping[timeframe] || timeframe;
    setTimeframeFilter(backendTimeframe);
  };
  
  const handleApiError = (error, operation) => {
    console.error(`Error during ${operation}:`, error);
    
    // Show a more user-friendly error message
    let errorMessage = `Failed to ${operation}.`;
    
    if (error.message) {
      errorMessage += ` ${error.message}`;
    }
    
    if (error.response && error.response.status) {
      errorMessage += ` (Status: ${error.response.status})`;
    }
    
    showToast(errorMessage);
  };
  
  

  const [showToastMessage, setShowToastMessage] = useState('');
  
  const showToast = (message) => {
    setShowToastMessage(message);
    setTimeout(() => setShowToastMessage(''), 3000);
  };

  // Handle section navigation
  const navigateToSection = (section) => {
    // In a real application, this would use React Router to navigate
    // For now, we'll just show a message about where the navigation would go
    showToast(`Navigating to ${section} page`);
    
    // This is where you would navigate in a real app:
    // history.push(`/${section.toLowerCase().replace(/\s+/g, '-')}`);
    // or with React Router v6:
    // navigate(`/${section.toLowerCase().replace(/\s+/g, '-')}`);
    
    console.log(`Navigate to ${section} page`);
  };

  // Set up real-time invoice notifications (this would ideally use websockets)
  useEffect(() => {
    // This is a mock implementation. In production, you'd use Laravel Echo/Pusher
    // to listen for real-time events when new invoices are created
    const checkForNewInvoices = setInterval(async () => {
      try {
        const response = await fetch('/dashboard/recent');
        if (response.ok) {
          const latestInvoices = await response.json();
          
          // Check if there are any new invoices by comparing with current list
          if (latestInvoices && latestInvoices.length > 0 && 
              recentInvoices.length > 0 && 
              latestInvoices[0].id !== recentInvoices[0].id) {
            
            // Find new invoices that aren't in our current list
            const newOnes = latestInvoices.filter(inv => 
              !recentInvoices.some(existing => existing.id === inv.id)
            );
            
            if (newOnes.length > 0) {
              // Update recent invoices list
              setRecentInvoices(prev => [...newOnes, ...prev].slice(0, 5));
              // Increment notification count
              setNotifications(prev => prev + newOnes.length);
              // Show toast for the newest invoice
              showToast(`New invoice ${newOnes[0].id} created for ${newOnes[0].client}`);
            }
          }
        }
      } catch (error) {
        console.error('Error checking for new invoices:', error);
      }
    }, 30000); // Check every 30 seconds
    
    return () => clearInterval(checkForNewInvoices);
  }, [recentInvoices]);

  // Color schemes
  const COLORS = ['#0d6efd', '#0a58ca', '#3a86ff', '#90c1ff', '#cfe2ff'];
  
  // Updated status colors with new statuses
  const statusBadges = {
    'done': 'bg-success',
    'offset': 'bg-info',
    'billed': 'bg-primary',
    'revise': 'bg-warning',
    'cancelled': 'bg-danger'
  };

  // Helper function to capitalize status for display
  const formatStatus = (status) => {
  if (!status || typeof status !== 'string') return ''; // or return 'Unknown'
  return status.charAt(0).toUpperCase() + status.slice(1);
};


  // Helper to format dates in a consistent way
  const formatDate = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
      year: 'numeric', 
      month: 'short', 
      day: 'numeric'
    });
  };

  // Custom tooltip for the PieChart
  const CustomPieTooltip = ({ active, payload }) => {
    if (active && payload && payload.length) {
      return (
        <div className="bg-white p-3 shadow rounded border">
          <p className="fw-bold mb-1">{payload[0].name}</p>
          <p className="mb-1">Revenue: <span className="fw-bold">{payload[0].value}%</span></p>
          <p className="mb-0 text-muted small">
            Amount: ${payload[0].payload.amount?.toLocaleString() || 'N/A'}
          </p>
        </div>
      );
    }
    return null;
  };

  // Get available years for filter based on data
 const getAvailableYears = () => {
  const currentYear = new Date().getFullYear();
  const years = [];
  for (let i = currentYear; i >= currentYear - 5; i--) {
    years.push(i);
  }
  return years;
};

  // Card header with navigation
  const SectionHeader = ({ title, onViewMore }) => (
    <div className="d-flex justify-content-between align-items-center mb-3">
      <h5 className="card-title mb-0">{title}</h5>
      <button 
        className="btn btn-outline-primary btn-sm d-flex align-items-center" 
        onClick={onViewMore}
      >
        View Details <ChevronRight size={16} className="ms-1" />
      </button>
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
        
        {/* Dashboard Header with Refresh Button and Last Updated */}
        <div className="d-flex justify-content-between align-items-center mb-4">
          <div>
            <h2>Invoice Dashboard</h2>
            {dashboardMetrics.lastUpdated && (
              <p className="text-muted small mb-0">
                Last updated: {dashboardMetrics.lastUpdated.toLocaleString()}
              </p>
            )}
          </div>
          <button 
            className="btn btn-outline-primary d-flex align-items-center" 
            onClick={refreshData} 
            disabled={isLoading}
          >
            <RefreshCw size={16} className={`me-1 ${isLoading ? 'animate__animated animate__spin' : ''}`} />
            Refresh Data
          </button>
        </div>
        
        {/* Summary Cards */}
        <div className="row g-4 mb-4">
          <div className="col-md-6 col-lg-3">
            <div className="card shadow-sm h-100 border-start border-primary border-4">
              <div className="card-body">
                <div className="d-flex justify-content-between align-items-start">
                  <div>
                    <p className="text-muted small mb-1">Total Revenue</p>
                    <p className="display-6 fw-bold text-dark mb-0">
                      ${dashboardMetrics.totalRevenue.toLocaleString()}
                    </p>
                  </div>
                  <div className="bg-primary bg-opacity-10 p-2 rounded-circle">
                    <DollarSign size={20} className="text-primary" />
                  </div>
                </div>
                {dashboardMetrics.yearOnYearGrowth !== 0 && (
                  <div className="mt-2 d-flex align-items-center small">
                    {dashboardMetrics.yearOnYearGrowth > 0 ? (
                      <>
                        <ArrowUp size={16} className="text-success me-1" />
                        <span className="text-success">{dashboardMetrics.yearOnYearGrowth}%</span>
                      </>
                    ) : (
                      <>
                        <ArrowDown size={16} className="text-danger me-1" />
                        <span className="text-danger">{Math.abs(dashboardMetrics.yearOnYearGrowth)}%</span>
                      </>
                    )}
                    <span className="text-muted ms-1">vs last year</span>
                  </div>
                )}
              </div>
            </div>
          </div>
          
          <div className="col-md-6 col-lg-3">
            <div className="card shadow-sm h-100 border-start border-danger border-4">
              <div className="card-body">
                <div className="d-flex justify-content-between align-items-start">
                  <div>
                    <p className="text-muted small mb-1">Invoices to Revise</p>
                    <p className="display-6 fw-bold text-dark mb-0">${dashboardMetrics.totalOverdue.toLocaleString()}</p>
                  </div>
                  <div className="bg-danger bg-opacity-10 p-2 rounded-circle">
                    <Clock size={20} className="text-danger" />
                  </div>
                </div>
                <div className="mt-2 d-flex align-items-center small">
                  <span className="text-muted">{overdueInvoices.length} invoices pending revision</span>
                </div>
              </div>
            </div>
          </div>
          
          <div className="col-md-6 col-lg-3">
            <div className="card shadow-sm h-100 border-start border-success border-4">
              <div className="card-body">
                <div className="d-flex justify-content-between align-items-start">
                  <div>
                    <p className="text-muted small mb-1">Avg. Invoice Value</p>
                    <p className="display-6 fw-bold text-dark mb-0">${dashboardMetrics.avgInvoiceValue.toLocaleString()}</p>
                  </div>
                  <div className="bg-success bg-opacity-10 p-2 rounded-circle">
                    <Briefcase size={20} className="text-success" />
                  </div>
                </div>
                {dashboardMetrics.monthOnMonthGrowth !== 0 && (
                  <div className="mt-2 d-flex align-items-center small">
                    {dashboardMetrics.monthOnMonthGrowth > 0 ? (
                      <>
                        <ArrowUp size={16} className="text-success me-1" />
                        <span className="text-success">{dashboardMetrics.monthOnMonthGrowth}%</span>
                      </>
                    ) : (
                      <>
                        <ArrowDown size={16} className="text-danger me-1" />
                        <span className="text-danger">{Math.abs(dashboardMetrics.monthOnMonthGrowth)}%</span>
                      </>
                    )}
                    <span className="text-muted ms-1">vs last month</span>
                  </div>
                )}
              </div>
            </div>
          </div>
          
          <div className="col-md-6 col-lg-3">
            <div className="card shadow-sm h-100 border-start border-4 border-purple" style={{borderColor: '#6f42c1'}}>
              <div className="card-body">
                <div className="d-flex justify-content-between align-items-start">
                  <div>
                    <p className="text-muted small mb-1">Active Clients</p>
                    <p className="display-6 fw-bold text-dark mb-0">{dashboardMetrics.activeClients}</p>
                  </div>
                  <div className="p-2 rounded-circle" style={{backgroundColor: 'rgba(111, 66, 193, 0.1)'}}>
                    <UserPlus size={20} style={{color: '#6f42c1'}} />
                  </div>
                </div>
                {dashboardMetrics.newClientsThisMonth > 0 && (
                  <div className="mt-2 d-flex align-items-center small">
                    <ArrowUp size={16} className="text-success me-1" />
                    <span className="text-success">{dashboardMetrics.newClientsThisMonth}</span>
                    <span className="text-muted ms-1">new this month</span>
                  </div>
                )}
              </div>
            </div>
          </div>
        </div>
        
        {/* Main Charts */}
        <div className="row g-4 mb-4">
        {/* Revenue Chart */}
          <div className="col-lg-6">
            <div className="card shadow-sm h-100 cursor-pointer hover-shadow" 
                onClick={() => window.location.href = '/revenue-analysis'}
                style={{transition: 'all 0.2s ease'}}>
              <div className="card-body">
                <SectionHeader 
                  title="Revenue Per Month" 
                  onViewMore={() => window.location.href = '/revenue-analysis'} 
                />
                <div className="d-flex justify-content-between align-items-center mb-3">
                  <div className="d-flex gap-2">
                    <div className="dropdown">
                      <button className="btn btn-sm btn-outline-primary dropdown-toggle" 
                              type="button" 
                              onClick={(e) => {
                                e.stopPropagation();
                                setDropdownOpen(!dropdownOpen);
                              }}>
                        {selectedYear}
                      </button>
                      <ul className={`dropdown-menu ${dropdownOpen ? 'show' : ''}`}>
                        {getAvailableYears().map(year => (
                          <li key={year}>
                            <button 
                              className={`dropdown-item ${selectedYear === year ? 'active' : ''}`}
                              onClick={(e) => {
                                e.stopPropagation();
                                handleYearChange(year);
                                setDropdownOpen(false);
                              }}
                            >
                              {year}
                            </button>
                          </li>
                        ))}
                      </ul>
                    </div>
                    <div className="dropdown">
                      <button className="btn btn-sm btn-light" 
                              type="button"
                              onClick={(e) => e.stopPropagation()}>
                        <Filter size={16} />
                      </button>
                    </div>
                  </div>
                </div>
                
                {isLoading ? (
                  <div className="d-flex justify-content-center align-items-center h-100">
                    <div className="spinner-border text-primary" role="status">
                      <span className="visually-hidden">Loading...</span>
                    </div>
                  </div>
                ) : revenueData.length > 0 ? (
                  <ResponsiveContainer width="100%" height={300}>
                    <LineChart data={revenueData}>
                      <CartesianGrid strokeDasharray="3 3" stroke="#f0f0f0" />
                      <XAxis dataKey="month" />
                      <YAxis 
                        tickFormatter={(value) => `$${value/1000}k`}
                      />
                      <Tooltip 
                        formatter={(value, name) => {
                          const formatters = {
                            'revenue': [`$${value.toLocaleString()}`, 'Revenue'],
                            'net': [`$${value.toLocaleString()}`, 'Net Profit'],
                            'total_expenses': [`$${value.toLocaleString()}`, 'Total Expenses']
                          };
                          return formatters[name] || [`$${value.toLocaleString()}`, name];
                        }}
                        labelFormatter={(label) => `Month: ${label}`}
                      />
                      <Legend />
                      <Line 
                        type="monotone" 
                        dataKey="revenue" 
                        stroke="#0d6efd" 
                        strokeWidth={3}
                        dot={{ stroke: '#0a58ca', strokeWidth: 2, r: 4 }}
                        activeDot={{ r: 6, stroke: '#0a58ca', strokeWidth: 2 }}
                      />
                    </LineChart>
                  </ResponsiveContainer>
                ) : (
                  <div className="d-flex justify-content-center align-items-center h-100">
                    <p className="text-muted">No revenue data available for {selectedYear}</p>
                  </div>
                )}
              </div>
              <div className="card-footer bg-transparent text-center text-primary">
                <small className="d-flex align-items-center justify-content-center">
                  Click to view detailed revenue analysis <ArrowRight size={14} className="ms-1" />
                </small>
              </div>
            </div>
          </div>

          
          {/* Services Breakdown */}
          <div className="col-lg-6">
          <div className="card shadow-sm h-100 cursor-pointer hover-shadow" 
                onClick={() => window.location.href = '/services-breakdown'}
                style={{ transition: 'all 0.2s ease' }}>
              <div className="card-body">
                <SectionHeader 
                  title="Service Breakdown" 
                  onViewMore={() => window.location.href = '/services-breakdown'} 
                />

                <div className="d-flex justify-content-between align-items-center mb-3">
                  <div className="dropdown">
                    <button className="btn btn-sm btn-outline-primary dropdown-toggle" 
                            type="button" 
                            id="timeframeDropdown" 
                            data-bs-toggle="dropdown" 
                            aria-expanded="false"
                            onClick={(e) => e.stopPropagation()}>
                      {timeframeFilter === 'year' ? 'Yearly' : 
                       timeframeFilter === 'month' ? 'Monthly' : 'Quarterly'}
                    </button>
                    <ul className="dropdown-menu" aria-labelledby="timeframeDropdown">
                      <li>
                        <button 
                          className="dropdown-item" 
                          onClick={(e) => {
                            e.stopPropagation();
                            handleTimeframeChange('year');
                          }}
                        >
                          Yearly
                        </button>
                      </li>
                      <li>
                        <button 
                          className="dropdown-item" 
                          onClick={(e) => {
                            e.stopPropagation();
                            handleTimeframeChange('quarter');
                          }}
                        >
                          Quarterly
                        </button>
                      </li>
                      <li>
                        <button 
                          className="dropdown-item" 
                          onClick={(e) => {
                            e.stopPropagation();
                            handleTimeframeChange('month');
                          }}
                        >
                          Monthly
                        </button>
                      </li>
                    </ul>
                  </div>
                </div>
                <div className="row">
                  <div className="col-12">
                    {categoryData.length > 0 ? (
                      <div className="d-flex justify-content-center align-items-center">
                        <ResponsiveContainer width="100%" height={300}>
                          <PieChart>
                            <Pie
                              data={categoryData}
                              cx="50%"
                              cy="50%"
                              labelLine={false}
                              outerRadius={100}
                              innerRadius={60}
                              fill="#8884d8"
                              dataKey="value"
                              label={({name, percent}) => `${name} ${(percent * 100).toFixed(0)}%`}
                            >
                              {categoryData.map((entry, index) => (
                                <Cell key={`cell-${index}`} fill={COLORS[index % COLORS.length]} />
                              ))}
                            </Pie>
                            <Tooltip 
                              content={<CustomPieTooltip />}
                            />
                          </PieChart>
                        </ResponsiveContainer>
                      </div>
                    ) : (
                      <div className="d-flex justify-content-center align-items-center h-100">
                        <p className="text-muted">No category data available for the selected period</p>
                      </div>
                    )}
                    <div className="text-center mt-2">
                      <p className="text-muted small">Hover over chart sections to see service details</p>
                    </div>
                  </div>
                </div>
              </div>
              <div className="card-footer bg-transparent text-center text-primary">
                <small className="d-flex align-items-center justify-content-center">
                  Click to view detailed service analysis <ArrowRight size={14} className="ms-1" />
                </small>
              </div>
            </div>
          </div>
        </div>
        
        {/* Client Leaderboard and Recent Invoices */}
        <div className="row g-4">
          {/* Client Leaderboard */}
          <div className="col-lg-6">
            <div className="card shadow-sm h-100 cursor-pointer hover-shadow" 
                onClick={() => window.location.href = '/client-leaderboard'}

                 style={{transition: 'all 0.2s ease'}}>
              <div className="card-body">
                <SectionHeader 
                  title="Client Leaderboard" 
                  onViewMore={() => navigateToSection('Client Leaderboard')} 
                />
                {topClients.length > 0 ? (
                  <div className="table-responsive">
                    <table className="table table-hover">
                      <thead>
                        <tr>
                          <th className="text-start">Client</th>
                          <th className="text-end">Revenue</th>
                          <th className="text-end">Invoices</th>
                        </tr>
                      </thead>
                      <tbody>
                        {topClients.map((client, index) => (
                          <tr key={index} className={index === 0 ? "table-primary bg-opacity-10" : ""}>
                            <td className="align-middle">
                              <div className="d-flex align-items-center">
                                <div className="d-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary fw-bold me-2" style={{width: "32px", height: "32px"}}>
                                  {index + 1}
                                </div>
                                <span className="fw-medium">{client.name}</span>
                              </div>
                            </td>
                            <td className="text-end fw-medium">${client.revenue.toLocaleString()}</td>
                            <td className="text-end text-muted">{client.invoices}</td>
                          </tr>
                        ))}
                      </tbody>
                    </table>
                  </div>
                ) : (
                  <div className="d-flex justify-content-center align-items-center h-100">
                    <p className="text-muted">No client data available for the selected period</p>
                  </div>
                )}
              </div>
              <div className="card-footer bg-transparent text-center text-primary">
                <small className="d-flex align-items-center justify-content-center">
                  Click to view complete client analysis <ArrowRight size={14} className="ms-1" />
                </small>
              </div>
            </div>
          </div>
          
          {/* Recent Invoices & Real-time Tracking */}
          <div className="col-lg-6">
            <div className="card shadow-sm h-100 cursor-pointer hover-shadow" 
            
                 style={{transition: 'all 0.2s ease'}}>
              <div className="card-body">
                <div className="d-flex justify-content-between align-items-center mb-3">
                  <div className="d-flex align-items-center">
                    <h5 className="card-title mb-0">Real-time Invoice Tracking</h5>
                    <div className="ms-2 position-relative">
                      <span className="position-absolute spinner-grow spinner-grow-sm text-success" 
                            style={{width: '8px', height: '8px'}}></span>
                      <span className="position-relative d-inline-block rounded-circle bg-success ms-1" 
                            style={{width: '8px', height: '8px'}}></span>
                    </div>
                  </div>
                  
                </div>
                {recentInvoices.length > 0 ? (
                  <div style={{maxHeight: '240px', overflowY: 'auto'}}>
                    {recentInvoices.map((invoice, index) => (
                      <div key={index} className={`card mb-2 border-start border-4 ${index === 0 ? 'border-primary' : 'border-light'}`}>
                        <div className={`card-body py-2 px-3 ${index === 0 ? 'animate__animated animate__pulse animate__infinite' : ''}`}>
                          <div className="d-flex justify-content-between">
                            <div>
                              <div className="d-flex align-items-center">
                                <span className="fw-medium">{invoice.id}</span>
                            <span className={`ms-2 badge ${statusBadges[invoice.status ? invoice.status.toLowerCase() : 'default']}`}>

                                  {formatStatus(invoice.status)}
                                </span>
                              </div>
                              <p className="small text-muted mb-0">{invoice.client}</p>
                            </div>
                            <div className="text-end">
                              <p className="fw-medium mb-0">${invoice.amount.toLocaleString()}</p>
                              <p className="small text-muted mb-0">{invoice.created}</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    ))}
                  </div>
                ) : (
                  <div className="d-flex justify-content-center align-items-center" style={{height: '100px'}}>
                    <p className="text-muted">No recent invoices available</p>
                  </div>
                )}
                
                {/* Invoices to Revise */}
                <div className="mt-4">
                  <h6 className="mb-3">Invoices To Revise</h6>
                  {overdueInvoices.length > 0 ? (
                    <div className="table-responsive">
                      <table className="table table-sm">
                        <thead>
                          <tr>
                            <th>Invoice</th>
                            <th>Client</th>
                            <th className="text-end">Days</th>
                          </tr>
                        </thead>
                        <tbody>
                          {overdueInvoices.map((invoice, index) => (
                            <tr key={index}>
                              <td className="fw-medium">{invoice.id}</td>
                              <td className="text-muted">{invoice.client}</td>
                              <td className="text-end fw-medium">${invoice.amount.toLocaleString()}</td>
                              <td className={`text-end fw-medium ${invoice.daysOverdue > 10 ? 'text-danger' : 'text-warning'}`}>
                                {invoice.daysOverdue} days
                              </td>
                            </tr>
                          ))}
                        </tbody>
                      </table>
                    </div>
                  ) : (
                    <div className="alert alert-success py-2">
                      No invoices currently need revision.
                    </div>
                  )}
                </div>
              </div>
             
            </div>
          </div>
        </div>
        <div className="row g-4 mt-4">
  <div className="col-lg-6">
    <ClientStatusChart />
  </div>
  
  {/* You can place another chart or widget here */}
  <div className="col-lg-6">
    {/* Maybe another chart or widget */}
  </div>
</div>
        {/* CSS for hover effect - Add to your component */}
        <style jsx>{`
          .hover-shadow:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.12) !important;
            cursor: pointer;
          }
          
          .cursor-pointer {
            cursor: pointer;
          }
        `}</style>
      </main>
    </div>

  );
  
}