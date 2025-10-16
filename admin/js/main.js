// Global Variables
let currentPage = 'dashboard';
let monthlyChart, typeChart, paymentChart, donorTypeChart;

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    checkAuth();
    setupEventListeners();
    loadDashboard();
});

// Check authentication - DISABLED FOR TESTING
function checkAuth() {
    // Skip authentication for testing
    document.getElementById('adminName').textContent = 'Test Admin';
    sessionStorage.setItem('admin_id', '1');
    
    // Check if admin is logged in
    // fetch('../api/auth.php')
    //     .then(response => response.json())
    //     .then(data => {
    //         if (!data.success && !sessionStorage.getItem('admin_id')) {
    //             window.location.href = 'login.html';
    //         } else {
    //             if (data.user) {
    //                 document.getElementById('adminName').textContent = data.user.full_name;
    //                 sessionStorage.setItem('admin_id', data.user.id);
    //             }
    //         }
    //     })
    //     .catch(() => {
    //         // If auth check fails, try to continue
    //         console.log('Auth check failed, continuing...');
    //     });
}

// Setup event listeners
function setupEventListeners() {
    // Navigation
    document.querySelectorAll('.nav-item').forEach(item => {
        item.addEventListener('click', function(e) {
            if (this.id === 'logoutBtn') {
                logout();
                return;
            }
            e.preventDefault();
            const page = this.dataset.page;
            navigateToPage(page);
        });
    });
    
    // Menu toggle
    document.getElementById('menuToggle').addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('collapsed');
    });
}

// Navigation
function navigateToPage(page) {
    // Update active nav
    document.querySelectorAll('.nav-item').forEach(item => {
        item.classList.remove('active');
    });
    document.querySelector(`[data-page="${page}"]`).classList.add('active');
    
    // Hide all pages
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    
    // Show selected page
    document.getElementById(`${page}-page`).classList.add('active');
    
    // Update page title
    const titles = {
        'dashboard': 'Dashboard',
        'donations': 'Donations',
        'donors': 'Donors',
        'campaigns': 'Organizations',
        'analytics': 'Analytics'
    };
    document.getElementById('pageTitle').textContent = titles[page];
    
    // Load page data
    switch(page) {
        case 'dashboard':
            loadDashboard();
            break;
        case 'donations':
            loadDonations();
            break;
        case 'donors':
            loadDonors();
            break;
        case 'campaigns':
            loadOrganizations();
            break;
        case 'analytics':
            loadAnalytics();
            break;
    }
}

// Logout
function logout() {
    fetch('../api/logout.php')
        .then(() => {
            sessionStorage.clear();
            window.location.href = 'login.html';
        });
}

// Load Dashboard
function loadDashboard() {
    fetch('../api/analytics.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateDashboardStats(data.data);
                createMonthlyChart(data.data.monthly);
                createTypeChart(data.data.byType);
                populateRecentDonations(data.data.recent);
            }
        })
        .catch(error => console.error('Error loading dashboard:', error));
}

function updateDashboardStats(data) {
    document.getElementById('totalAmount').textContent = 
        '$' + (data.totalAmount?.total_amount || 0).toLocaleString();
    document.getElementById('totalDonors').textContent = 
        (data.orgStats?.length || 0);
    document.getElementById('totalDonations').textContent = 
        (data.totals?.total_donations || 0);
    document.getElementById('activeCampaigns').textContent = 
        (data.orgStats?.length || 0);
}

function createMonthlyChart(data) {
    const ctx = document.getElementById('monthlyChart');
    if (monthlyChart) monthlyChart.destroy();
    
    monthlyChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.map(d => d.month),
            datasets: [{
                label: 'Donations',
                data: data.map(d => d.total_amount),
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

function createTypeChart(data) {
    const ctx = document.getElementById('typeChart');
    if (typeChart) typeChart.destroy();
    
    typeChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: data.map(d => d.Donation_type),
            datasets: [{
                data: data.map(d => d.count),
                backgroundColor: [
                    '#667eea',
                    '#764ba2',
                    '#f093fb',
                    '#f5576c',
                    '#4facfe'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
}

function populateRecentDonations(data) {
    const tbody = document.getElementById('recentTableBody');
    tbody.innerHTML = '';
    
    data.forEach(donation => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${new Date(donation.Date).toLocaleDateString()}</td>
            <td>${donation.Donor_Name}</td>
            <td>${donation.Amount ? '$' + donation.Amount : donation.Item_description}</td>
            <td>${donation.Donation_type}</td>
            <td><span class="badge badge-${getStatusClass(donation.Status)}">${donation.Status}</span></td>
        `;
        tbody.appendChild(row);
    });
}

// Load Donations
function loadDonations() {
    fetch('../api/donations.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                populateDonationsTable(data.data);
            }
        })
        .catch(error => console.error('Error loading donations:', error));
}

function populateDonationsTable(data) {
    const tbody = document.getElementById('donationsTableBody');
    tbody.innerHTML = '';
    
    data.forEach(donation => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${donation.Donation_id}</td>
            <td>${new Date(donation.Date).toLocaleDateString()}</td>
            <td>${donation.Donor_Name}</td>
            <td>${donation.Amount ? '$' + donation.Amount : donation.Item_description + ' (x' + donation.Quantity + ')'}</td>
            <td>${donation.Donation_type}</td>
            <td>${donation.Payment_method || 'N/A'}</td>
            <td><span class="badge badge-${getStatusClass(donation.Status)}">${donation.Status}</span></td>
            <td>
                <button class="btn btn-sm btn-primary" onclick="editDonation(${donation.Donation_id})">
                    <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-sm btn-danger" onclick="deleteDonation(${donation.Donation_id})">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Load Donors
function loadDonors() {
    fetch('../api/donors.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                populateDonorsTable(data.data);
            }
        })
        .catch(error => console.error('Error loading donors:', error));
}

function populateDonorsTable(data) {
    const tbody = document.getElementById('donorsTableBody');
    tbody.innerHTML = '';
    
    data.forEach(donor => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${donor.Donor_ID}</td>
            <td>${donor.Donor_Name}</td>
            <td>${donor.Donor_Email}</td>
            <td>${donor.Donor_Phone}</td>
            <td>Donor</td>
            <td>${new Date(donor.created_at).toLocaleDateString()}</td>
            <td>
                <button class="btn btn-sm btn-primary" onclick="editDonor(${donor.Donor_ID})">
                    <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-sm btn-danger" onclick="deleteDonor(${donor.Donor_ID})">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Load Organizations
function loadOrganizations() {
    fetch('../api/organizations.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                populateOrganizationsTable(data.data);
            }
        })
        .catch(error => console.error('Error loading organizations:', error));
}

function populateOrganizationsTable(data) {
    const tbody = document.getElementById('campaignsTableBody');
    tbody.innerHTML = '';
    
    data.forEach(org => {
        // Calculate raised amount (would need additional API call)
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${org.Org_ID}</td>
            <td>${org.Org_Name}</td>
            <td>${org.Type}</td>
            <td>${org.Org_Phone}</td>
            <td>Active</td>
            <td><span class="badge badge-success">Active</span></td>
            <td>
                <button class="btn btn-sm btn-primary" onclick="editOrganization(${org.Org_ID})">
                    <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-sm btn-danger" onclick="deleteOrganization(${org.Org_ID})">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Load Analytics
function loadAnalytics() {
    fetch('../api/analytics.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                createPaymentChart(data.data.byOrg);
                createDonorTypeChart(data.data.byStatus);
                populateTopDonors(data.data.topDonors);
            }
        })
        .catch(error => console.error('Error loading analytics:', error));
}

function createPaymentChart(data) {
    const ctx = document.getElementById('paymentChart');
    if (paymentChart) paymentChart.destroy();
    
    paymentChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: data.map(d => d.Org_Name),
            datasets: [{
                label: 'Total Amount',
                data: data.map(d => d.total_amount),
                backgroundColor: '#667eea'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
}

function createDonorTypeChart(data) {
    const ctx = document.getElementById('donorTypeChart');
    if (donorTypeChart) donorTypeChart.destroy();
    
    donorTypeChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: data.map(d => d.Status),
            datasets: [{
                data: data.map(d => d.count),
                backgroundColor: [
                    '#667eea',
                    '#10b981',
                    '#f59e0b',
                    '#ef4444'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
}

function populateTopDonors(data) {
    const tbody = document.getElementById('topDonorsTableBody');
    tbody.innerHTML = '';
    
    data.forEach((donor, index) => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>#${index + 1}</td>
            <td>${donor.Donor_Name}</td>
            <td>${donor.Donor_Email}</td>
            <td>Donor</td>
            <td>${donor.donation_count}</td>
            <td>$${donor.total_donated}</td>
        `;
        tbody.appendChild(row);
    });
}

// Helper Functions
function getStatusClass(status) {
    const classes = {
        'Completed': 'success',
        'Pending': 'warning',
        'Failed': 'danger',
        'Active': 'success'
    };
    return classes[status] || 'info';
}

// CRUD Functions (simplified - would need full implementation)
function editDonation(id) {
    alert('Edit donation ' + id + ' - Feature to be implemented');
}

function deleteDonation(id) {
    if (confirm('Are you sure you want to delete this donation?')) {
        fetch('../api/donations.php', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ Donation_id: id })
        })
        .then(() => loadDonations());
    }
}

function editDonor(id) {
    alert('Edit donor ' + id + ' - Feature to be implemented');
}

function deleteDonor(id) {
    if (confirm('Are you sure you want to delete this donor?')) {
        fetch('../api/donors.php', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ Donor_ID: id })
        })
        .then(() => loadDonors());
    }
}

function editOrganization(id) {
    alert('Edit organization ' + id + ' - Feature to be implemented');
}

function deleteOrganization(id) {
    if (confirm('Are you sure you want to delete this organization?')) {
        fetch('../api/organizations.php', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ Org_ID: id })
        })
        .then(() => loadOrganizations());
    }
}


