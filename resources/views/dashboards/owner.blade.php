@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Header -->
   <div class="header">
    <h1>Welcome, {{ auth()->user()->first_name . ' ' . auth()->user()->last_name ?? 'Property Owner' }}</h1>
</div>

    <!-- Dashboard Overview -->
    <div class="dashboard-section" id="dashboard">
        <h2>Overview</h2>
        <div class="analytics-grid">
            <div class="analytics-card">
                <h3>Total Listings</h3>
                <p>4</p>
            </div>
            <div class="analytics-card">
                <h3>Bookings This Month</h3>
                <p>12</p>
            </div>
            <div class="analytics-card">
                <h3>Pending Reviews</h3>
                <p>3</p>
            </div>
            <div class="analytics-card">
                <h3>New Messages</h3>
                <p>5</p>
            </div>
        </div>
    </div>

    <!-- Manage Listings -->
    <div class="dashboard-section" id="listings">
        <h2>Manage Listings</h2>
        <div class="form-group">
            <h3>Add New Listing</h3>
            <label for="listing-name">Name</label>
            <input type="text" id="listing-name" placeholder="e.g., Cozy Hostel">
            <label for="listing-price">Price</label>
            <input type="text" id="listing-price" placeholder="e.g., UGX 300,000/month">
            <label for="listing-desc">Description</label>
            <textarea id="listing-desc" placeholder="e.g., Spacious rooms, 5 mins from MUST"></textarea>
            <label for="listing-image">Image</label>
            <input type="file" id="listing-image" accept="image/*">
            <label for="listing-status">Status</label>
            <select id="listing-status">
                <option value="Available">Available</option>
                <option value="Booked">Booked</option>
                <option value="Maintenance">Under Maintenance</option>
            </select>
            <button onclick="addListing()">Add Listing</button>
        </div>
        <div class="bulk-actions">
            <button onclick="bulkDelete()">Delete Selected</button>
        </div>
        <table class="listings-table">
            <thead>
                <tr>
                    <th><input type="checkbox" id="select-all" onclick="toggleSelectAll()"></th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="listings-body">
                <tr>
                    <td><input type="checkbox" class="listing-checkbox"></td>
                    <td>Cozy Hostel - Mbarara</td>
                    <td>UGX 300,000/month</td>
                    <td>Spacious rooms, 5 mins from MUST</td>
                    <td>Available</td>
                    <td>
                        <button class="edit-btn" onclick="editListing(this)">Edit</button>
                        <button class="delete-btn" onclick="deleteListing(this)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td><input type="checkbox" class="listing-checkbox"></td>
                    <td>Modern Apartment - Ntungamo</td>
                    <td>UGX 500,000/month</td>
                    <td>Fully furnished, near shops</td>
                    <td>Booked</td>
                    <td>
                        <button class="edit-btn" onclick="editListing(this)">Edit</button>
                        <button class="delete-btn" onclick="deleteListing(this)">Delete</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Bookings -->
    <div class="dashboard-section" id="bookings">
        <h2>Bookings</h2>
        <div class="form-group">
            <label for="booking-filter">Filter by Status</label>
            <select id="booking-filter" onchange="filterBookings()">
                <option value="All">All</option>
                <option value="Confirmed">Confirmed</option>
                <option value="Pending">Pending</option>
            </select>
        </div>
        <table class="listings-table">
            <thead>
                <tr>
                    <th>Listing</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="bookings-body">
                <tr>
                    <td>Cozy Hostel</td>
                    <td>John Doe</td>
                    <td>March 20, 2025</td>
                    <td>Confirmed</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Single Room</td>
                    <td>Jane Smith</td>
                    <td>March 22, 2025</td>
                    <td>Pending</td>
                    <td>
                        <button class="approve-btn" onclick="approveBooking(this)">Approve</button>
                        <button class="delete-btn" onclick="rejectBooking(this)">Reject</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Reviews -->
    <div class="dashboard-section" id="reviews">
        <h2>Reviews</h2>
        <table class="listings-table">
            <thead>
                <tr>
                    <th>Listing</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Cozy Hostel</td>
                    <td>★★★★☆ (4/5)</td>
                    <td>"Great place, very affordable!"</td>
                    <td>
                        <button class="edit-btn" onclick="replyReview(this)">Reply</button>
                        <button class="delete-btn" onclick="deleteReview(this)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>Modern Apartment</td>
                    <td>★★★★★ (5/5)</td>
                    <td>"Loved the furnishing!"</td>
                    <td>
                        <button class="edit-btn" onclick="replyReview(this)">Reply</button>
                        <button class="delete-btn" onclick="deleteReview(this)">Delete</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Messages -->
    <div class="dashboard-section" id="messages">
        <h2>Messages</h2>
        <table class="listings-table">
            <thead>
                <tr>
                    <th><input type="checkbox" id="select-all-messages" onclick="toggleSelectAllMessages()"></th>
                    <th>Sender</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="messages-body">
                <tr>
                    <td><input type="checkbox" class="message-checkbox"></td>
                    <td>Sarah</td>
                    <td>"Is the hostel available next month?"</td>
                    <td>March 19, 2025</td>
                    <td>Unread</td>
                    <td>
                        <button class="edit-btn" onclick="replyMessage(this)">Reply</button>
                        <button class="approve-btn" onclick="markMessageRead(this)">Mark Read</button>
                    </td>
                </tr>
                <tr>
                    <td><input type="checkbox" class="message-checkbox"></td>
                    <td>Peter</td>
                    <td>"Great service, thank you!"</td>
                    <td>March 18, 2025</td>
                    <td>Read</td>
                    <td>
                        <button class="edit-btn" onclick="replyMessage(this)">Reply</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Analytics -->
    <div class="dashboard-section" id="analytics">
        <h2>Analytics</h2>
        <div class="analytics-grid">
            <div class="analytics-card">
                <h3>Views This Week</h3>
                <p>150</p>
            </div>
            <div class="analytics-card">
                <h3>Average Rating</h3>
                <p>4.2/5</p>
            </div>
            <div class="analytics-card">
                <h3>Revenue This Month</h3>
                <p>UGX 2,500,000</p>
            </div>
            <div class="analytics-card">
                <h3>Occupancy Rate</h3>
                <p>85%</p>
            </div>
        </div>
        <button onclick="alert('Export coming soon!')">Export as CSV</button>
    </div>

    <!-- JavaScript for Dashboard -->
    <script>
        // Sidebar Navigation
        const sidebarLinks = document.querySelectorAll('.sidebar a');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function() {
                sidebarLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Listings Management
        function addListing() {
            const name = document.getElementById('listing-name').value;
            const price = document.getElementById('listing-price').value;
            const desc = document.getElementById('listing-desc').value;
            const image = document.getElementById('listing-image').files[0];
            const status = document.getElementById('listing-status').value;
            if (name && price && desc) {
                const tbody = document.getElementById('listings-body');
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td><input type="checkbox" class="listing-checkbox"></td>
                    <td>${name}</td>
                    <td>${price}</td>
                    <td>${desc}</td>
                    <td>${status}</td>
                    <td>
                        <button class="edit-btn" onclick="editListing(this)">Edit</button>
                        <button class="delete-btn" onclick="deleteListing(this)">Delete</button>
                    </td>
                `;
                tbody.appendChild(row);
                document.getElementById('listing-name').value = '';
                document.getElementById('listing-price').value = '';
                document.getElementById('listing-desc').value = '';
                document.getElementById('listing-image').value = '';
                document.getElementById('listing-status').value = 'Available';
                alert('Listing added successfully!');
            } else {
                alert('Please fill in all required fields.');
            }
        }

        function editListing(button) {
            const row = button.parentElement.parentElement;
            const name = row.cells[1].textContent;
            const price = row.cells[2].textContent;
            const desc = row.cells[3].textContent;
            const status = row.cells[4].textContent;
            const newName = prompt('Edit Name:', name);
            const newPrice = prompt('Edit Price:', price);
            const newDesc = prompt('Edit Description:', desc);
            const newStatus = prompt('Edit Status (Available/Booked/Maintenance):', status);
            if (newName && newPrice && newDesc && newStatus) {
                row.cells[1].textContent = newName;
                row.cells[2].textContent = newPrice;
                row.cells[3].textContent = newDesc;
                row.cells[4].textContent = newStatus;
                alert('Listing updated!');
            }
        }

        function deleteListing(button) {
            if (confirm('Are you sure you want to delete this listing?')) {
                button.parentElement.parentElement.remove();
                alert('Listing deleted!');
            }
        }

        function toggleSelectAll() {
            const selectAll = document.getElementById('select-all');
            const checkboxes = document.querySelectorAll('.listing-checkbox');
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
        }

        function bulkDelete() {
            const checkboxes = document.querySelectorAll('.listing-checkbox:checked');
            if (checkboxes.length > 0 && confirm('Delete selected listings?')) {
                checkboxes.forEach(cb => cb.parentElement.parentElement.remove());
                alert('Selected listings deleted!');
            }
        }

        // Bookings Management
        function approveBooking(button) {
            const row = button.parentElement.parentElement;
            row.cells[3].textContent = 'Confirmed';
            button.parentElement.innerHTML = '';
            alert('Booking approved!');
        }

        function rejectBooking(button) {
            if (confirm('Are you sure you want to reject this booking?')) {
                button.parentElement.parentElement.remove();
                alert('Booking rejected!');
            }
        }

        function filterBookings() {
            const filter = document.getElementById('booking-filter').value;
            const rows = document.querySelectorAll('#bookings-body tr');
            rows.forEach(row => {
                const status = row.cells[3].textContent;
                row.style.display = (filter === 'All' || status === filter) ? '' : 'none';
            });
        }

        // Reviews Management
        function deleteReview(button) {
            if (confirm('Are you sure you want to delete this review?')) {
                button.parentElement.parentElement.remove();
                alert('Review deleted!');
            }
        }

        function replyReview(button) {
            const row = button.parentElement.parentElement;
            const listing = row.cells[0].textContent;
            const reply = prompt(`Reply to review for ${listing}:`);
            if (reply) {
                alert(`Reply sent for ${listing}: "${reply}"`);
            }
        }

        // Messages Management
        function replyMessage(button) {
            const row = button.parentElement.parentElement;
            const sender = row.cells[1].textContent;
            const reply = prompt(`Reply to ${sender}:`);
            if (reply) {
                alert(`Reply sent to ${sender}: "${reply}"`);
                markMessageRead(button);
            }
        }

        function markMessageRead(button) {
            const row = button.parentElement.parentElement;
            row.cells[4].textContent = 'Read';
            alert('Message marked as read!');
        }

        function toggleSelectAllMessages() {
            const selectAll = document.getElementById('select-all-messages');
            const checkboxes = document.querySelectorAll('.message-checkbox');
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
        }
    </script>
@endsection

<div class="top-navbar">
    <input type="text" placeholder="Search listings, bookings..." class="nav-search">
    <div class="nav-items">
        <!-- Notifications -->
        <div class="nav-item" id="notifications">
            <span>🔔</span> Notifications
            <span class="badge">3</span>
            <div class="dropdown-content">
                <p>New booking for Cozy Hostel</p>
                <p>Review submitted</p>
                <p>Message from Sarah</p>
                <button onclick="alert('Marked as read')">Mark All Read</button>
            </div>
        </div>

        <!-- Messages -->
        <div class="nav-item" id="messages">
            <span>✉️</span> Messages
            <span class="badge">5</span>
            <div class="dropdown-content">
                <p>Sarah: "Is the hostel available?"</p>
                <p>Peter: "Great service!"</p>
                <button onclick="composeMessage()">Compose</button>
            </div>
        </div>

        <!-- Profile -->
        <div class="nav-item profile-dropdown" id="profile">
            <div class="profile-toggle">
                <span>👤</span>
                <img src="https://via.placeholder.com/40" alt="Profile" class="profile-pic">
                <span>{{ auth()->user()->name ?? 'John Doe' }}</span>
            </div>
            <div class="dropdown-content">
                <div class="profile-info">
                    <img src="https://via.placeholder.com/60" alt="Profile" class="profile-pic">
                    <p><strong>{{ auth()->user()->name ?? 'John Doe' }}</strong></p>
                    <p>{{ auth()->user()->email ?? 'john.doe@renteasy.com' }}</p>
                    <a href="{{ route('settings.index') }}"><button>Edit Profile</button></a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    let dropdowns = document.querySelectorAll(".nav-item");

    dropdowns.forEach((item) => {
        item.addEventListener("click", function (event) {
            event.stopPropagation(); // Prevents immediate closing
            closeAllDropdowns(); // Close other dropdowns
            let dropdownContent = this.querySelector(".dropdown-content");
            if (dropdownContent) {
                dropdownContent.style.display = dropdownContent.style.display === "block" ? "none" : "block";
            }
        });
    });

    // Close dropdowns when clicking outside
    document.addEventListener("click", function () {
        closeAllDropdowns();
    });

    function closeAllDropdowns() {
        document.querySelectorAll(".dropdown-content").forEach((dropdown) => {
            dropdown.style.display = "none";
        });
    }
});

function composeMessage() {
    alert("Opening message composer...");
}
</script>