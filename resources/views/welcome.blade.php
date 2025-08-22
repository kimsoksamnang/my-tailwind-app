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
    <div class="container mx-auto p-4 md:p-8">

        <!-- Theme Toggle Button -->
        <div class="flex justify-end mb-8">
            <button onclick="toggleTheme()" class="btn btn-neutral">Toggle Theme</button>
        </div>

        <!-- Header Section (Hero) -->
        <div class="hero bg-base-200 rounded-box p-8 mb-12 shadow-lg">
            <div class="hero-content text-center">
                <div class="max-w-md">
                    <h1 class="text-5xl font-bold">Hello, DaisyUI! 👋</h1>
                    <p class="py-6 text-base-content/80">
                        Explore some of the most common components you can use in your projects.
                        Toggle between dark and light themes to see how they adapt automatically.
                    </p>
                    <button class="btn btn-primary">Get Started</button>
                </div>
            </div>
        </div>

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
                <!-- Simple Card -->
                <div class="card bg-base-300 shadow-xl rounded-box">
                    <div class="card-body">
                        <h3 class="card-title">Simple Card</h3>
                        <p>This is a basic card component with a body and title.</p>
                        <div class="card-actions justify-end mt-4">
                            <button class="btn btn-sm btn-primary">More Info</button>
                        </div>
                    </div>
                </div>

                <!-- Image Card -->
                <div class="card bg-base-300 shadow-xl rounded-box">
                    <figure><img src="https://placehold.co/600x400/1e293b/d4d4d4?text=Placeholder+Image"
                            alt="Placeholder" /></figure>
                    <div class="card-body">
                        <h3 class="card-title">Card with Image</h3>
                        <p>Cards are great for grouping related content, like an image and text.</p>
                    </div>
                </div>

                <!-- Card with Actions -->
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
                    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Your account has been successfully created!</span>
                </div>
                <div role="alert" class="alert alert-error rounded-box shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 14l2-2m0 0l2-2m-2 2L8 8m4 4l2 2m-2-2m-6 2a9 9 0 1118 0 9 9 0 01-18 0z" />
                    </svg>
                    <span>Error! The form data was invalid.</span>
                </div>
            </div>
        </div>

        <!-- Navbar Section -->
        <div class="mb-12">
            <h2 class="text-3xl font-bold mb-4">Navbar</h2>
            <div class="navbar bg-base-200 rounded-box shadow-lg">
                <div class="navbar-start">
                    <a class="btn btn-ghost text-xl">My App</a>
                </div>
                <div class="navbar-center hidden lg:flex">
                    <ul class="menu menu-horizontal px-1">
                        <li><a>Home</a></li>
                        <li><a>About</a></li>
                        <li>
                            <details>
                                <summary>Products</summary>
                                <ul class="p-2 bg-base-100 rounded-t-none">
                                    <li><a>Product A</a></li>
                                    <li><a>Product B</a></li>
                                </ul>
                            </details>
                        </li>
                    </ul>
                </div>
                <div class="navbar-end">
                    <a class="btn">Login</a>
                </div>
            </div>
        </div>

    </div>
</body>

</html>
