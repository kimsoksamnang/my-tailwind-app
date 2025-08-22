<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DaisyUI Component Practice</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        function toggleTheme() {
            const html = document.documentElement;
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', newTheme);
        }
    </script>
</head>

<body class="bg-base-100 text-base-content font-sans">
    <div class="flex flex-col min-h-screen">
        <!-- Admin-style Navbar -->
        <div class="navbar bg-base-200 shadow-lg px-4 md:px-8">
            <div class="navbar-start">
                <a class="btn btn-ghost text-xl">Admin Dashboard</a>
            </div>
            <div class="navbar-end flex-grow">
                <ul class="menu menu-horizontal px-1">
                    <li><a>Users</a></li>
                    <li><a>Settings</a></li>
                    <li>
                        <details>
                            <summary>Reports</summary>
                            <ul class="p-2 bg-base-100 rounded-t-none z-10">
                                <li><a>Sales</a></li>
                                <li><a>Analytics</a></li>
                            </ul>
                        </details>
                    </li>
                </ul>
                <button onclick="toggleTheme()" class="btn btn-sm btn-ghost ml-4">Toggle Theme</button>
            </div>
        </div>

        <div class="container mx-auto p-4 md:p-8 flex-grow">

            <!-- CRUD Example Section -->
            <div class="mb-12">
                <h2 class="text-3xl font-bold mb-4">CRUD Example (Users)</h2>

                <!-- User Table -->
                <div class="overflow-x-auto rounded-box shadow-xl mb-6">
                    <table class="table w-full">
                        <!-- head -->
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- row 1 -->
                            <tr class="hover">
                                <td>1</td>
                                <td>Cy Ganderton</td>
                                <td>cy@example.com</td>
                                <td>
                                    <div class="badge badge-success">Active</div>
                                </td>
                                <td class="flex gap-2">
                                    <button class="btn btn-sm btn-info">Edit</button>
                                    <button class="btn btn-sm btn-error">Delete</button>
                                </td>
                            </tr>
                            <!-- row 2 -->
                            <tr class="hover">
                                <td>2</td>
                                <td>Hart Hagerty</td>
                                <td>hart@example.com</td>
                                <td>
                                    <div class="badge badge-error">Inactive</div>
                                </td>
                                <td class="flex gap-2">
                                    <button class="btn btn-sm btn-info">Edit</button>
                                    <button class="btn btn-sm btn-error">Delete</button>
                                </td>
                            </tr>
                            <!-- row 3 -->
                            <tr class="hover">
                                <td>3</td>
                                <td>Brice Swyre</td>
                                <td>brice@example.com</td>
                                <td>
                                    <div class="badge badge-success">Active</div>
                                </td>
                                <td class="flex gap-2">
                                    <button class="btn btn-sm btn-info">Edit</button>
                                    <button class="btn btn-sm btn-error">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Create New User Form -->
                <div class="card bg-base-300 shadow-xl rounded-box p-6">
                    <h3 class="card-title mb-4">Add New User</h3>
                    <div class="flex flex-col md:flex-row gap-4">
                        <label class="form-control w-full">
                            <div class="label"><span class="label-text">Name</span></div>
                            <input type="text" placeholder="John Doe" class="input input-bordered w-full" />
                        </label>
                        <label class="form-control w-full">
                            <div class="label"><span class="label-text">Email</span></div>
                            <input type="email" placeholder="john.doe@example.com"
                                class="input input-bordered w-full" />
                        </label>
                    </div>
                    <div class="mt-6 flex justify-end">
                        <button class="btn btn-primary">Add User</button>
                    </div>
                </div>

            </div>

            <div class="divider"></div>

            <!-- Support Ticket System Section -->
            <div class="mb-12">
                <h2 class="text-3xl font-bold mb-4">Support Ticket System</h2>

                <!-- Tickets Table -->
                <div class="overflow-x-auto rounded-box shadow-xl mb-6">
                    <table class="table w-full">
                        <!-- head -->
                        <thead>
                            <tr>
                                <th>Ticket ID</th>
                                <th>Subject</th>
                                <th>Status</th>
                                <th>Priority</th>
                                <th>Assigned To</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Ticket 1 -->
                            <tr class="hover">
                                <td>#001</td>
                                <td>Login issues on mobile</td>
                                <td>
                                    <div class="badge badge-warning">In Progress</div>
                                </td>
                                <td>
                                    <div class="badge badge-error">High</div>
                                </td>
                                <td>Alice</td>
                                <td class="flex gap-2">
                                    <button class="btn btn-sm btn-info">View</button>
                                    <button class="btn btn-sm btn-success">Close</button>
                                </td>
                            </tr>
                            <!-- Ticket 2 -->
                            <tr class="hover">
                                <td>#002</td>
                                <td>Feedback on new feature</td>
                                <td>
                                    <div class="badge badge-success">Closed</div>
                                </td>
                                <td>
                                    <div class="badge badge-ghost">Low</div>
                                </td>
                                <td>Bob</td>
                                <td class="flex gap-2">
                                    <button class="btn btn-sm btn-info">View</button>
                                    <button class="btn btn-sm btn-success" disabled>Closed</button>
                                </td>
                            </tr>
                            <!-- Ticket 3 -->
                            <tr class="hover">
                                <td>#003</td>
                                <td>Unable to upload files</td>
                                <td>
                                    <div class="badge badge-info">Open</div>
                                </td>
                                <td>
                                    <div class="badge badge-warning">Medium</div>
                                </td>
                                <td>Not Assigned</td>
                                <td class="flex gap-2">
                                    <button class="btn btn-sm btn-info">View</button>
                                    <button class="btn btn-sm btn-success">Close</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Create New Ticket Form -->
                <div class="card bg-base-300 shadow-xl rounded-box p-6">
                    <h3 class="card-title mb-4">Create New Ticket</h3>
                    <div class="flex flex-col gap-4">
                        <label class="form-control w-full">
                            <div class="label"><span class="label-text">Subject</span></div>
                            <input type="text" placeholder="e.g., App Crashes on Startup"
                                class="input input-bordered w-full" />
                        </label>
                        <label class="form-control w-full">
                            <div class="label"><span class="label-text">Description</span></div>
                            <textarea class="textarea textarea-bordered h-24" placeholder="Please describe your issue in detail."></textarea>
                        </label>
                        <label class="form-control w-full max-w-xs">
                            <div class="label"><span class="label-text">Priority</span></div>
                            <select class="select select-bordered">
                                <option disabled selected>Select priority</option>
                                <option>High</option>
                                <option>Medium</option>
                                <option>Low</option>
                            </select>
                        </label>
                    </div>
                    <div class="mt-6 flex justify-end">
                        <button class="btn btn-primary">Submit Ticket</button>
                    </div>
                </div>

            </div>

            <div class="divider"></div>

            <!-- All other sections -->
            <!-- Buttons Section -->
            <div class="mb-12">
                <h2 class="text-3xl font-bold mb-4">Buttons</h2>
                <div class="flex flex-wrap items-center gap-4">
                    <button class="btn btn-primary">Primary</button>
                    <button class="btn btn-secondary">Secondary</button>
                    <button class="btn btn-accent">Accent</button>
                    <button class="btn btn-info">Info</button>
                    <button class="btn btn-success">Success</button>
                    <button class="btn btn-warning">Warning</button>
                    <button class="btn btn-error">Error</button>
                    <button class="btn btn-ghost">Ghost</button>
                    <button class="btn btn-link">Link</button>
                </div>
            </div>

            <!-- Cards Section -->
            <div class="mb-12">
                <h2 class="text-3xl font-bold mb-4">Cards</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="card bg-base-300 shadow-xl rounded-box">
                        <div class="card-body">
                            <h3 class="card-title">Simple Card</h3>
                            <p>This is a basic card component with a body and title.</p>
                            <div class="card-actions justify-end mt-4">
                                <button class="btn btn-sm btn-primary">More Info</button>
                            </div>
                        </div>
                    </div>
                    <div class="card bg-base-300 shadow-xl rounded-box">
                        <figure><img src="https://placehold.co/600x400/1e293b/d4d4d4?text=Placeholder+Image"
                                alt="Placeholder" /></figure>
                        <div class="card-body">
                            <h3 class="card-title">Card with Image</h3>
                            <p>Cards are great for grouping related content, like an image and text.</p>
                        </div>
                    </div>
                    <div class="card bg-base-300 shadow-xl rounded-box">
                        <div class="card-body">
                            <h3 class="card-title">Card with Action Buttons</h3>
                            <p>Here's how you can add buttons to the footer of a card.</p>
                            <div class="card-actions justify-center mt-4">
                                <button class="btn btn-sm btn-outline">Cancel</button>
                                <button class="btn btn-sm btn-secondary">Confirm</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Forms Section -->
            <div class="mb-12">
                <h2 class="text-3xl font-bold mb-4">Forms</h2>
                <div class="flex flex-col gap-6">
                    <label class="form-control w-full max-w-lg">
                        <div class="label">
                            <span class="label-text">Your Name</span>
                        </div>
                        <input type="text" placeholder="Type here" class="input input-bordered w-full" />
                    </label>
                    <label class="form-control w-full max-w-lg">
                        <div class="label">
                            <span class="label-text">Select an option</span>
                        </div>
                        <select class="select select-bordered">
                            <option disabled selected>Pick one</option>
                            <option>Option 1</option>
                            <option>Option 2</option>
                            <option>Option 3</option>
                        </select>
                    </label>
                    <label class="form-control w-full max-w-lg">
                        <div class="label">
                            <span class="label-text">Your bio</span>
                        </div>
                        <textarea class="textarea textarea-bordered h-24" placeholder="Type your bio here"></textarea>
                    </label>
                </div>
            </div>

            <!-- Stats Section -->
            <div class="mb-12">
                <h2 class="text-3xl font-bold mb-4">Stats</h2>
                <div class="stats stats-vertical lg:stats-horizontal shadow rounded-box w-full">
                    <div class="stat">
                        <div class="stat-figure text-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                class="inline-block w-8 h-8 stroke-current">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="stat-title">Downloads</div>
                        <div class="stat-value">31K</div>
                        <div class="stat-desc">Jan 1st - Feb 1st</div>
                    </div>
                    <div class="stat">
                        <div class="stat-figure text-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                class="inline-block w-8 h-8 stroke-current">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4">
                                </path>
                            </svg>
                        </div>
                        <div class="stat-title">New Users</div>
                        <div class="stat-value">4,200</div>
                        <div class="stat-desc">↗︎ 400 (22%)</div>
                    </div>
                    <div class="stat">
                        <div class="stat-figure text-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                class="inline-block w-8 h-8 stroke-current">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4">
                                </path>
                            </svg>
                        </div>
                        <div class="stat-title">New Registers</div>
                        <div class="stat-value">1,200</div>
                        <div class="stat-desc">↘︎ 90 (14%)</div>
                    </div>
                </div>
            </div>

            <!-- Alerts Section -->
            <div class="mb-12">
                <h2 class="text-3xl font-bold mb-4">Alerts</h2>
                <div class="flex flex-col gap-4">
                    <div role="alert" class="alert alert-info rounded-box shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            class="stroke-current shrink-0 w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>New software update available. Click to download.</span>
                    </div>
                    <div role="alert" class="alert alert-success rounded-box shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6"
                            fill="none" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Your account has been successfully created!</span>
                    </div>
                    <div role="alert" class="alert alert-error rounded-box shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6"
                            fill="none" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 14l2-2m0 0l2-2m-2 2L8 8m4 4l2 2m-2-2m-6 2a9 9 0 1118 0 9 9 0 01-18 0z" />
                        </svg>
                        <span>Error! The form data was invalid.</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</body>

</html>
