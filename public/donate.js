// Set today's date as default
document.getElementById('date').valueAsDate = new Date();

// Load donors and organizations
async function loadData() {
    try {
        // Check if donor is logged in
        const loggedInDonorId = sessionStorage.getItem('donor_id');
        const loggedInDonorName = sessionStorage.getItem('donor_name');
        
        if (loggedInDonorId) {
            // If logged in, auto-select the donor
            const donorSelect = document.getElementById('donorId');
            donorSelect.innerHTML = `<option value="${loggedInDonorId}">${loggedInDonorName} (You)</option>`;
            donorSelect.disabled = true; // Disable the dropdown
        } else {
            // Load all donors for selection
            const donorsResponse = await fetch('../api/donors.php');
            const donorsData = await donorsResponse.json();
            
            const donorSelect = document.getElementById('donorId');
            donorSelect.innerHTML = '<option value="">-- Select Donor --</option>';
            
            if (donorsData.success) {
                donorsData.data.forEach(donor => {
                    const option = document.createElement('option');
                    option.value = donor.Donor_ID;
                    option.textContent = `${donor.Donor_Name} (${donor.Donor_Email})`;
                    donorSelect.appendChild(option);
                });
            }
        }
        
        // Load organizations
        const orgsResponse = await fetch('../api/organizations.php');
        const orgsData = await orgsResponse.json();
        
        const orgSelect = document.getElementById('orgId');
        orgSelect.innerHTML = '<option value="">-- Select Organization --</option>';
        
        if (orgsData.success) {
            orgsData.data.forEach(org => {
                const option = document.createElement('option');
                option.value = org.Org_ID;
                option.textContent = `${org.Org_Name} (${org.Type})`;
                orgSelect.appendChild(option);
            });
        }
    } catch (error) {
        console.error('Error loading data:', error);
        showError('Failed to load data. Please refresh the page.');
    }
}

// Toggle donation type fields
function toggleDonationDetails() {
    const donationType = document.getElementById('donationType').value;
    const monetaryFields = document.getElementById('monetaryFields');
    const inkindFields = document.getElementById('inkindFields');
    
    monetaryFields.style.display = donationType === 'Monetary' ? 'block' : 'none';
    inkindFields.style.display = donationType === 'In-Kind' ? 'block' : 'none';
    
    // Clear fields when switching types
    if (donationType !== 'Monetary') {
        document.getElementById('amount').value = '';
        document.getElementById('paymentMethod').value = '';
        document.getElementById('transactionId').value = '';
    }
    if (donationType !== 'In-Kind') {
        document.getElementById('itemDescription').value = '';
        document.getElementById('quantity').value = '';
        document.getElementById('deliveryStatus').value = 'Pending';
    }
}

// Handle form submission
document.getElementById('donationForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    // Convert numeric fields
    if (data.Amount) data.Amount = parseFloat(data.Amount);
    if (data.Quantity) data.Quantity = parseInt(data.Quantity);
    
    try {
        const response = await fetch('../api/donations.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showSuccess('Donation submitted successfully! Thank you for your generosity.');
            this.reset();
            toggleDonationDetails();
            setTimeout(() => {
                // Redirect to dashboard if logged in, otherwise reload
                if (sessionStorage.getItem('donor_id')) {
                    window.location.href = 'donor-dashboard.html';
                } else {
                    window.location.reload();
                }
            }, 2000);
        } else {
            showError(result.message || 'Donation submission failed. Please try again.');
        }
    } catch (error) {
        showError('An error occurred. Please try again.');
        console.error('Error:', error);
    }
});

function showSuccess(message) {
    const successDiv = document.createElement('div');
    successDiv.className = 'success-message show';
    successDiv.innerHTML = `<i class="fas fa-check-circle"></i> ${message}`;
    
    const form = document.getElementById('donationForm');
    form.insertBefore(successDiv, form.firstChild);
    
    setTimeout(() => {
        successDiv.remove();
    }, 5000);
}

function showError(message) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message show';
    errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
    
    const form = document.getElementById('donationForm');
    form.insertBefore(errorDiv, form.firstChild);
    
    setTimeout(() => {
        errorDiv.remove();
    }, 5000);
}

// Initialize
loadData();


