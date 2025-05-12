// resources/js/app.js
import './bootstrap';
import React from 'react';
import { createRoot } from 'react-dom/client';
import InvoiceDashboard from './components/InvoiceDashboard';
import EmployeeDashboard from './components/EmployeeDashboard';
import 'bootstrap';

console.log('App.js loaded');
document.addEventListener('DOMContentLoaded', () => {
    console.log('DOM loaded');
    const container = document.getElementById('invoice-dashboard');
    console.log('Container found:', !!container);
    
    if (container) {
        const root = createRoot(container);
        
        // Get the user role from a data attribute or global variable
        const isAdmin = container.dataset.isAdmin === 'true';
        console.log('User is admin:', isAdmin);
        
        // Render the appropriate dashboard based on user role
        if (isAdmin) {
            root.render(React.createElement(InvoiceDashboard));
        } else {
            root.render(React.createElement(EmployeeDashboard));
        }
    }
});