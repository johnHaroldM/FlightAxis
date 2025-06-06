import React, { useState, useEffect } from 'react';
import { 
  PieChart, Pie, Cell, ResponsiveContainer, Tooltip, Legend
} from 'recharts';

export default function ClientStatusChart() {
  const [clients, setClients] = useState([]);
  const [selectedClient, setSelectedClient] = useState(null);
  const [statusData, setStatusData] = useState([]);
  const [isLoading, setIsLoading] = useState(false);

  // Fetch all available clients
  useEffect(() => {
    const fetchClients = async () => {
      try {
        // In a real app, this would fetch from your API
        const response = await fetch('/api/clients');
        if (response.ok) {
          const data = await response.json();
          setClients(data);
          // Optionally select the first client by default
          if (data.length > 0) {
            setSelectedClient(data[0].id);
            fetchClientStatusData(data[0].id);
          }
        }
      } catch (error) {
        console.error('Error fetching clients:', error);
      }
    };

    fetchClients();
  }, []);

  // Fetch status data for a specific client
  const fetchClientStatusData = async (clientId) => {
    if (!clientId) return;
    
    setIsLoading(true);
    try {
      // In production, this would be a real API call
      const response = await fetch(`/api/clients/${clientId}/invoice-status`);
      if (response.ok) {
        const data = await response.json();
        setStatusData(data);
      }
    } catch (error) {
      console.error('Error fetching client status data:', error);
    } finally {
      setIsLoading(false);
    }
  };

  // Handle client selection change
  const handleClientChange = (e) => {
    const clientId = e.target.value;
    setSelectedClient(clientId);
    fetchClientStatusData(clientId);
  };

  // Professional color palette for invoice statuses
  const STATUS_COLORS = {
    // Primary statuses with refined colors
    'done': '#616161',     // neutral gray instead of green
    'offset': '#0277BD',   // subtle blue
    'billed': '#1565C0',   // rich blue
    'revise': '#F9A825',   // muted gold
    'cancelled': '#C62828', // refined red
  
    // Additional statuses with complementary professional colors
    'pending': '#5E35B1',  // deep purple
    'draft': '#4527A0',    // indigo
    'processing': '#EF6C00', // amber
    'disputed': '#00796B',  // teal
  
    // Default still distinctive but professional
    'default': '#00695C'   // dark teal as default
  };
  
  // Get color for a status - use mapping or a consistent fallback
const getStatusColor = (statusName) => {
  if (!statusName || typeof statusName !== 'string') {
    return STATUS_COLORS.default; // fallback color
  }
  return STATUS_COLORS[statusName.toLowerCase()] || STATUS_COLORS.default;
};

  

  // Custom tooltip for the PieChart
  const CustomTooltip = ({ active, payload }) => {
    if (active && payload && payload.length) {
      const data = payload[0].payload;
      return (
        <div className="bg-white p-3 shadow rounded border">
          <p className="fw-bold mb-1">{data.name}</p>
          <p className="mb-1">Count: <span className="fw-bold">{data.value}</span></p>
          <p className="mb-0">Percentage: <span className="fw-bold">{data.percentage}%</span></p>
        </div>
      );
    }
    return null;
  };

  // Format legend text
  const renderLegend = (props) => {
    const { payload } = props;
    
    return (
      <ul className="list-unstyled d-flex flex-wrap justify-content-center mt-3 mb-0">
        {payload.map((entry, index) => (
          <li key={`legend-${index}`} className="mx-3 d-flex align-items-center">
            <div 
              style={{
                width: 10,
                height: 10,
                backgroundColor: entry.color,
                marginRight: 5,
                borderRadius: '50%'
              }}
            />
            <span className="small">{entry.value} ({entry.payload.percentage}%)</span>
          </li>
        ))}
      </ul>
    );
  };

  return (
    <div className="card shadow-sm h-100 cursor-pointer hover-shadow">
      <div className="card-body">
        <div className="d-flex justify-content-between align-items-center mb-3">
          <h5 className="card-title mb-0">Invoice Status by Client</h5>
          <div className="form-group mb-0" onClick={(e) => e.stopPropagation()}>
            <select 
              className="form-select form-select-sm" 
              value={selectedClient || ''} 
              onChange={handleClientChange}
              aria-label="Select client"
            >
              <option value="">Select a client</option>
              {clients.map(client => (
                <option key={client.id} value={client.id}>{client.name}</option>
              ))}
            </select>
          </div>
        </div>
        
        {isLoading ? (
          <div className="d-flex justify-content-center align-items-center" style={{height: '300px'}}>
            <div className="spinner-border text-primary" role="status">
              <span className="visually-hidden">Loading...</span>
            </div>
          </div>
        ) : statusData.length > 0 ? (
          <ResponsiveContainer width="100%" height={300}>
            <PieChart>
              <Pie
                data={statusData}
                cx="50%"
                cy="50%"
                labelLine={false}
                outerRadius={100}
                fill="#8884d8"
                dataKey="value"
              >
                {statusData.map((entry, index) => (
                  <Cell key={`cell-${index}`} fill={getStatusColor(entry.name)} />
                ))}
              </Pie>
              <Tooltip content={<CustomTooltip />} />
              <Legend content={renderLegend} />
            </PieChart>
          </ResponsiveContainer>
        ) : (
          <div className="d-flex justify-content-center align-items-center" style={{height: '300px'}}>
            <p className="text-muted">
              {selectedClient ? 'No invoice data available for this client' : 'Please select a client'}
            </p>
          </div>
        )}
      </div>
    </div>
  );
}