<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />

    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Product Catalog | RPLANTERZ</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        agri: {
                            50: "#edf8ef",
                            100: "#d8efdc",
                            200: "#b5dfbd",
                            500: "#2e7d32",
                            600: "#24813a",
                            700: "#176b31",
                            800: "#104c29",
                            900: "#0a3820",
                        },
                    },

                    boxShadow: {
                        card: "0 5px 22px rgba(26, 61, 37, 0.07)",
                        sidebar: "8px 0 28px rgba(7, 39, 22, 0.14)",
                    },
                },
            },
        };
    </script>

    <style>
        body {
            min-width: 320px;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.22);
            border-radius: 999px;
        }
    </style>
</head>

<body class="bg-[#f8faf8] font-sans text-slate-900">

    <div class="min-h-screen">

        <!-- Mobile Sidebar Backdrop -->
        <button id="sidebarBackdrop" type="button" aria-label="Close navigation"
            class="fixed inset-0 z-40 hidden bg-slate-950/45 backdrop-blur-sm lg:hidden"></button>

        <!-- Sidebar -->
        <aside id="sidebar"
            class="custom-scrollbar fixed inset-y-0 left-0 z-50 flex w-[270px] -translate-x-full flex-col overflow-y-auto bg-gradient-to-b from-[#07472b] to-[#022f20] text-white shadow-sidebar transition-transform duration-300 lg:translate-x-0">

            <!-- Brand -->
            <a href="{{ url('/') }}" class="flex min-h-[92px] items-center gap-3 border-b border-white/10 px-5">
                <span class="grid h-12 w-12 place-items-center rounded-full bg-white/10 text-[#42d665]">
                    <i data-lucide="leaf" class="h-8 w-8"></i>
                </span>

                <span>
                    <strong class="block text-xl font-extrabold tracking-[0.04em]">
                        RPLANTERZ
                    </strong>

                    <small class="mt-1 block text-[11px] text-white/70">
                        RBS Planterz Agri-Supply
                    </small>
                </span>
            </a>

            <!-- Close Button Mobile -->
            <button id="closeSidebar" type="button" aria-label="Close navigation"
                class="absolute right-4 top-6 grid h-9 w-9 place-items-center rounded-lg bg-white/10 lg:hidden">
                <i data-lucide="x" class="h-5 w-5"></i>
            </button>

            <!-- Navigation -->
            <nav class="p-4">
                <a href="{{ url()->current() }}"
                    class="flex min-h-14 items-center gap-3 rounded-xl bg-[#0d8a46] px-4 text-base font-bold text-white">
                    <i data-lucide="package" class="h-6 w-6"></i>
                    Products
                </a>

                <button id="customerLogoutButton" type="button"
                        class="flex min-h-14 w-full items-center gap-3 rounded-xl px-4 text-base font-semibold text-white/80 transition hover:bg-white/10 hover:text-white">
                        <i data-lucide="log-out" class="h-6 w-6"></i>
                        Logout
                </button>
            </nav>

            <!-- Sidebar Tagline -->
            <div class="mx-5 mt-auto rounded-2xl border border-white/10 bg-white/5 p-5 text-center">
                <i data-lucide="sprout" class="mx-auto h-14 w-14 text-[#35c95a]"></i>

                <div class="mx-auto my-5 h-px w-full bg-emerald-400/50"></div>

                <p class="text-lg font-semibold leading-8">
                    Growing together.<br />
                    Harvesting success.
                </p>
            </div>

            <!-- Copyright -->
            <div class="p-6 text-sm text-white/70">
                <p>© 2026 RPLANTERZ</p>
                <p class="mt-2">All rights reserved.</p>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="min-h-screen lg:ml-[270px]">

            <!-- Header -->
            <header
                class="sticky top-0 z-30 flex min-h-[92px] items-center border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">
                <button id="openSidebar" type="button" aria-label="Open navigation"
                    class="mr-4 grid h-11 w-11 place-items-center rounded-lg border border-slate-200 lg:hidden">
                    <i data-lucide="menu" class="h-6 w-6"></i>
                </button>

                <div>
                    <h1 class="text-2xl font-extrabold text-slate-950">
                        Products
                    </h1>

                    <p class="mt-1 text-sm text-slate-500">
                        View real-time stock availability for all products.
                    </p>
                </div>

                <div class="ml-auto flex items-center gap-3">

                    <!-- Customer Profile -->
                    <div class="flex items-center gap-3">
                        <span
                            class="grid h-11 w-11 place-items-center rounded-full bg-[#075e33] text-sm font-extrabold text-white">
                            C
                        </span>

                        <span class="hidden text-left sm:block">
                            <strong class="block text-sm">
                                Welcome, Customer
                            </strong>

                            <small class="mt-1 block text-xs text-slate-500">
                                Product Catalog
                            </small>
                        </span>
                    </div>
                </div>
            </header>

            <!-- Catalog -->
            <main class="p-4 sm:p-6 lg:p-7">

                <!-- Update Status -->
                <div class="flex flex-wrap items-center justify-end gap-3 text-xs text-slate-500">
                    <span>
                        Last updated: {{ now()->format('M j, Y g:i A') }}
                    </span>

                    <span
                        class="flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 font-bold text-emerald-700">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Live
                    </span>
                </div>

                <!-- Filters -->
                <section class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-[1.5fr_.65fr_.65fr_.8fr]">

                    <!-- Search -->
                    <label class="relative block">
                        <i data-lucide="search"
                            class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500"></i>

                        <input id="productSearch" type="search" placeholder="Search products by name..."
                            class="h-13 w-full rounded-xl border border-slate-300 bg-white py-3.5 pl-12 pr-4 text-sm outline-none transition focus:border-agri-500 focus:ring-4 focus:ring-agri-50" />
                    </label>

                    <!-- Category -->
                    <select id="categoryFilter"
                        class="h-13 rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-sm outline-none">
                        <option>All Categories</option>
                        <option>Fertilizer</option>
                        <option>Seeds</option>
                        <option>Crop Protection</option>
                        <option>Feeds</option>
                        <option>Soil & Media</option>
                    </select>

                    <!-- Brand -->
                    <select id="brandFilter"
                        class="h-13 rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-sm outline-none">
                        <option>All Brands</option>
                        <option>RBS Select</option>
                        <option>AgriGrow</option>
                    </select>

                    <!-- Sorting -->
                    <select id="sortFilter"
                        class="h-13 rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-sm outline-none">
                        <option value="name">Name (A-Z)</option>
                        <option value="price">Price (Low-High)</option>
                        <option value="stock">Stock (High-Low)</option>
                    </select>
                </section>

                <!-- Search Tip -->
                <div
                    class="mt-5 flex items-center gap-3 rounded-xl border border-emerald-100 bg-emerald-50/70 px-5 py-4 text-sm text-emerald-800">
                    <span class="grid h-8 w-8 flex-none place-items-center rounded-full bg-white text-emerald-600">
                        <i data-lucide="search" class="h-4 w-4"></i>
                    </span>

                    <p>
                        <strong>Tip:</strong>
                        Search by product name to check current branch availability.
                    </p>
                </div>

                <!-- Products and Contact -->
                <div class="mt-6 grid items-start gap-5 2xl:grid-cols-[minmax(0,1fr)_320px]">

                    <!-- Products -->
                    <section>
                        <div id="productGrid" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4"></div>

                        <!-- Empty Products -->
                        <div id="emptyProducts"
                            class="hidden rounded-xl border border-slate-200 bg-white p-12 text-center">
                            <i data-lucide="search-x" class="mx-auto h-12 w-12 text-slate-300"></i>

                            <h2 class="mt-4 text-xl font-extrabold text-slate-800">
                                No products found
                            </h2>

                            <p class="mt-2 text-sm text-slate-500">
                                Try a different product name or category.
                            </p>
                        </div>
                    </section>

                    <!-- Contact Owner -->
                    <aside
                        class="rounded-xl border border-slate-200 bg-white p-5 shadow-card 2xl:sticky 2xl:top-[118px]">
                        <div class="flex items-center gap-3">
                            <span class="grid h-12 w-12 place-items-center rounded-full bg-[#075e33] text-white">
                                <i data-lucide="user-round" class="h-6 w-6"></i>
                            </span>

                            <div>
                                <h2 class="text-base font-extrabold">
                                    Contact the Owner
                                </h2>

                                <p class="mt-1 text-xs text-slate-500">
                                    Questions or assistance?
                                </p>
                            </div>
                        </div>

                        <div class="mt-5 divide-y divide-slate-100 border-t border-slate-100">

                            <!-- Phone -->
                            <a href="tel:+639123456789" class="flex gap-3 py-4 transition hover:text-agri-700">
                                <i data-lucide="phone" class="mt-0.5 h-5 w-5 flex-none text-agri-700"></i>

                                <span>
                                    <strong class="block text-sm">
                                        Phone
                                    </strong>

                                    <small class="mt-1 block text-xs leading-5 text-slate-500">
                                        +63 912 345 6789
                                    </small>
                                </span>
                            </a>

                            <!-- Email -->
                            <a href="mailto:rbsplanterzagrisupply@yahoo.com"
                                class="flex gap-3 py-4 transition hover:text-agri-700">
                                <i data-lucide="mail" class="mt-0.5 h-5 w-5 flex-none text-agri-700"></i>

                                <span class="min-w-0">
                                    <strong class="block text-sm">
                                        Email
                                    </strong>

                                    <small class="mt-1 block break-all text-xs leading-5 text-slate-500">
                                        rbsplanterzagrisupply@yahoo.com
                                    </small>
                                </span>
                            </a>

                            <!-- Facebook -->
                            <a href="https://www.facebook.com/p/RBS-Agricultural-Supply-100063654353967/"
                                target="_blank" rel="noopener noreferrer"
                                class="flex gap-3 py-4 transition hover:text-agri-700">
                                <svg class="mt-0.5 h-5 w-5 flex-none text-agri-700" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M14 21v-8h3l1-4h-4V7c0-1.2.6-2 2-2h2V2h-3.2C11.7 2 10 3.9 10 6.8V9H7v4h3v8">
                                    </path>
                                </svg>

                                <span>
                                    <strong class="block text-sm">
                                        Facebook
                                    </strong>

                                    <small class="mt-1 block text-xs leading-5 text-slate-500">
                                        RBS Agricultural Supply
                                    </small>
                                </span>

                                <i data-lucide="external-link" class="ml-auto mt-1 h-4 w-4 text-slate-400"></i>
                            </a>

                            <!-- Address -->
                            <div class="flex gap-3 py-4">
                                <i data-lucide="map-pin" class="mt-0.5 h-5 w-5 flex-none text-agri-700"></i>

                                <span>
                                    <strong class="block text-sm">
                                        Address
                                    </strong>

                                    <small class="mt-1 block text-xs leading-5 text-slate-500">
                                        Poblacion, Kabacan, Cotabato
                                    </small>
                                </span>
                            </div>

                            <!-- Hours -->
                            <div class="flex gap-3 py-4">
                                <i data-lucide="clock-3" class="mt-0.5 h-5 w-5 flex-none text-agri-700"></i>

                                <span>
                                    <strong class="block text-sm">
                                        Business Hours
                                    </strong>

                                    <small class="mt-1 block text-xs leading-5 text-slate-500">
                                        Monday–Saturday<br />
                                        8:00 AM–5:00 PM
                                    </small>
                                </span>
                            </div>
                        </div>

                        <div class="mt-3 rounded-xl bg-emerald-50 p-4 text-sm leading-6 text-emerald-800">
                            We're here to help you grow better every day.
                        </div>
                    </aside>
                </div>

                <!-- Stock Availability Guide -->
                <section
                    class="mt-6 grid gap-4 rounded-xl border border-slate-200 bg-white p-5 sm:grid-cols-2 xl:grid-cols-4">
                    <div class="flex gap-3">
                        <i data-lucide="info" class="h-6 w-6 text-agri-700"></i>

                        <span>
                            <strong class="block text-sm">
                                Stock Availability Guide
                            </strong>

                            <small class="mt-1 block text-xs text-slate-500">
                                Updated per branch
                            </small>
                        </span>
                    </div>

                    <div class="flex gap-3">
                        <span class="mt-1 h-3 w-3 rounded-full bg-green-500"></span>

                        <span>
                            <strong class="block text-sm">
                                In Stock
                            </strong>

                            <small class="mt-1 block text-xs text-slate-500">
                                Sufficient stock available
                            </small>
                        </span>
                    </div>

                    <div class="flex gap-3">
                        <span class="mt-1 h-3 w-3 rounded-full bg-amber-500"></span>

                        <span>
                            <strong class="block text-sm">
                                Low Stock
                            </strong>

                            <small class="mt-1 block text-xs text-slate-500">
                                Almost at reorder level
                            </small>
                        </span>
                    </div>

                    <div class="flex gap-3">
                        <span class="mt-1 h-3 w-3 rounded-full bg-red-500"></span>

                        <span>
                            <strong class="block text-sm">
                                Out of Stock
                            </strong>

                            <small class="mt-1 block text-xs text-slate-500">
                                Currently unavailable
                            </small>
                        </span>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <script>
        const serverProducts = @json($products ?? null);

        const products = Array.isArray(serverProducts) && serverProducts.length > 0 ?
            serverProducts : [{
                    name: "Urea Fertilizer 50kg",
                    category: "Fertilizer",
                    brand: "RBS Select",
                    price: 500,
                    stock: 45,
                    unit: "bags",
                    kabacan: 45,
                    mlang: 20,
                    label: "UREA",
                    imageBackground: "from-emerald-50 to-emerald-100",
                    imageText: "text-emerald-700",
                },
                {
                    name: "Seeds Corn Hybrid",
                    category: "Seeds",
                    brand: "AgriGrow",
                    price: 250,
                    stock: 12,
                    unit: "bags",
                    kabacan: 12,
                    mlang: 6,
                    label: "CORN",
                    imageBackground: "from-yellow-50 to-amber-100",
                    imageText: "text-amber-700",
                },
                {
                    name: "Pesticide 500ml",
                    category: "Crop Protection",
                    brand: "RBS Select",
                    price: 350,
                    stock: 8,
                    unit: "bottles",
                    kabacan: 8,
                    mlang: 2,
                    label: "PEST",
                    imageBackground: "from-orange-50 to-orange-100",
                    imageText: "text-orange-700",
                },
                {
                    name: "Complete Feed 50kg",
                    category: "Feeds",
                    brand: "AgriGrow",
                    price: 650,
                    stock: 45,
                    unit: "sacks",
                    kabacan: 30,
                    mlang: 15,
                    label: "FEED",
                    imageBackground: "from-lime-50 to-lime-100",
                    imageText: "text-lime-700",
                },
                {
                    name: "Organic Fertilizer 25kg",
                    category: "Fertilizer",
                    brand: "RBS Select",
                    price: 400,
                    stock: 18,
                    unit: "bags",
                    kabacan: 12,
                    mlang: 6,
                    label: "ORGANIC",
                    imageBackground: "from-stone-50 to-amber-100",
                    imageText: "text-stone-700",
                },
                {
                    name: "Insecticide 1L",
                    category: "Crop Protection",
                    brand: "AgriGrow",
                    price: 450,
                    stock: 30,
                    unit: "bottles",
                    kabacan: 20,
                    mlang: 10,
                    label: "INSECT",
                    imageBackground: "from-green-50 to-green-100",
                    imageText: "text-green-700",
                },
                {
                    name: "Rice Seed 25kg",
                    category: "Seeds",
                    brand: "RBS Select",
                    price: 600,
                    stock: 55,
                    unit: "bags",
                    kabacan: 30,
                    mlang: 25,
                    label: "RICE",
                    imageBackground: "from-teal-50 to-teal-100",
                    imageText: "text-teal-700",
                },
                {
                    name: "Potting Mix 20kg",
                    category: "Soil & Media",
                    brand: "AgriGrow",
                    price: 280,
                    stock: 90,
                    unit: "bags",
                    kabacan: 60,
                    mlang: 30,
                    label: "POTTING",
                    imageBackground: "from-slate-100 to-slate-200",
                    imageText: "text-slate-700",
                },
            ];

        const pesoFormatter =
            new Intl.NumberFormat("en-PH", {
                style: "currency",
                currency: "PHP",
                minimumFractionDigits: 2,
            });

        const productGrid =
            document.getElementById("productGrid");

        const emptyProducts =
            document.getElementById("emptyProducts");

        const productSearch =
            document.getElementById("productSearch");

        const categoryFilter =
            document.getElementById("categoryFilter");

        const brandFilter =
            document.getElementById("brandFilter");

        const sortFilter =
            document.getElementById("sortFilter");

        function getStockStatus(product) {
            if (product.stock === 0) {
                return {
                    label: "Out of Stock",
                    className: "bg-red-100 text-red-700",
                };
            }

            if (product.stock <= 10) {
                return {
                    label: "Low Stock",
                    className: "bg-amber-100 text-amber-700",
                };
            }

            return {
                label: "In Stock",
                className: "bg-green-100 text-green-700",
            };
        }

        function getVisibleProducts() {
            const search =
                productSearch.value.trim().toLowerCase();

            const category =
                categoryFilter.value;

            const brand =
                brandFilter.value;

            const sort =
                sortFilter.value;

            const filteredProducts =
                products.filter(function(product) {
                    const matchesSearch =
                        product.name
                        .toLowerCase()
                        .includes(search);

                    const matchesCategory =
                        category === "All Categories" ||
                        product.category === category;

                    const matchesBrand =
                        brand === "All Brands" ||
                        product.brand === brand;

                    return (
                        matchesSearch &&
                        matchesCategory &&
                        matchesBrand
                    );
                });

            filteredProducts.sort(function(a, b) {
                if (sort === "price") {
                    return a.price - b.price;
                }

                if (sort === "stock") {
                    return b.stock - a.stock;
                }

                return a.name.localeCompare(b.name);
            });

            return filteredProducts;
        }

        function renderProducts() {
            const visibleProducts =
                getVisibleProducts();

            productGrid.innerHTML = "";

            if (visibleProducts.length === 0) {
                productGrid.classList.add("hidden");
                emptyProducts.classList.remove("hidden");
                return;
            }

            productGrid.classList.remove("hidden");
            emptyProducts.classList.add("hidden");

            visibleProducts.forEach(function(product) {
                const stockStatus =
                    getStockStatus(product);

                const productCard =
                    document.createElement("article");

                productCard.className =
                    "overflow-hidden rounded-xl border border-slate-200 bg-white p-4 shadow-card transition hover:-translate-y-1 hover:shadow-lg";

                productCard.innerHTML = `
          <div class="flex min-h-[150px] items-center gap-4">
            <div
              class="relative grid h-36 w-24 flex-none place-items-center overflow-hidden rounded-lg bg-gradient-to-b ${product.imageBackground} shadow-inner"
            >
              <span
                class="relative z-10 max-w-20 text-center text-sm font-black leading-4 ${product.imageText}"
              >
                ${product.label}
              </span>

              <i
                data-lucide="sprout"
                class="absolute bottom-3 h-8 w-8 opacity-30 ${product.imageText}"
              ></i>

              <div
                class="absolute inset-x-2 top-2 h-2 rounded-full bg-white/70"
              ></div>
            </div>

            <div class="min-w-0">
              <h2
                class="text-sm font-extrabold leading-5 text-slate-900"
              >
                ${product.name}
              </h2>

              <p
                class="mt-3 text-xs font-semibold text-emerald-700"
              >
                ${product.category}
              </p>

              <strong
                class="mt-6 block text-lg text-slate-950"
              >
                ${pesoFormatter.format(product.price)}
              </strong>
            </div>
          </div>

          <div class="mt-4 border-t border-slate-100 pt-4">
            <div class="flex items-end justify-between gap-3">
              <span>
                <small class="block text-xs text-slate-500">
                  Stock Available
                </small>

                <strong
                  class="mt-1 block text-lg text-[#18732f]"
                >
                  ${product.stock} ${product.unit}
                </strong>
              </span>

              <span
                class="rounded-full px-3 py-1.5 text-[10px] font-bold ${stockStatus.className}"
              >
                ${stockStatus.label}
              </span>
            </div>

            <p
              class="mt-4 border-t border-slate-100 pt-3 text-[11px] leading-5 text-slate-500"
            >
              <strong class="text-slate-700">
                Branches with Stock:
              </strong>

              Kabacan (${product.kabacan}),
              M'lang (${product.mlang})
            </p>
          </div>
        `;

                productGrid.appendChild(productCard);
            });

            lucide.createIcons();
        }

        productSearch.addEventListener(
            "input",
            renderProducts
        );

        categoryFilter.addEventListener(
            "change",
            renderProducts
        );

        brandFilter.addEventListener(
            "change",
            renderProducts
        );

        sortFilter.addEventListener(
            "change",
            renderProducts
        );

        // Mobile Sidebar
        document.addEventListener("DOMContentLoaded", () => {
            const customerLogoutModal = document.getElementById("customerLogoutModal");
            document.getElementById("customerLogoutButton").addEventListener("click", () => {
                customerLogoutModal.classList.remove("hidden");
                customerLogoutModal.classList.add("flex");
                lucide.createIcons();
            });
            document.getElementById("cancelCustomerLogout").addEventListener("click", () => {
                customerLogoutModal.classList.add("hidden");
                customerLogoutModal.classList.remove("flex");
            });
        });

        const sidebar =
            document.getElementById("sidebar");

        const sidebarBackdrop =
            document.getElementById("sidebarBackdrop");

        const openSidebar =
            document.getElementById("openSidebar");

        const closeSidebar =
            document.getElementById("closeSidebar");

        function showSidebar() {
            sidebar.classList.remove("-translate-x-full");
            sidebarBackdrop.classList.remove("hidden");
            document.body.classList.add("overflow-hidden");
        }

        function hideSidebar() {
            sidebar.classList.add("-translate-x-full");
            sidebarBackdrop.classList.add("hidden");
            document.body.classList.remove("overflow-hidden");
        }

        openSidebar.addEventListener(
            "click",
            showSidebar
        );

        closeSidebar.addEventListener(
            "click",
            hideSidebar
        );

        sidebarBackdrop.addEventListener(
            "click",
            hideSidebar
        );

        renderProducts();
        lucide.createIcons();
    </script>

    <div id="customerLogoutModal" class="fixed inset-0 z-[80] hidden items-center justify-center bg-slate-950/55 p-4 backdrop-blur-sm">
        <section role="dialog" aria-modal="true" aria-labelledby="customerLogoutTitle" class="w-full max-w-md rounded-3xl bg-white p-7 text-center shadow-2xl">
            <span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-emerald-50 text-emerald-700"><i data-lucide="sprout" class="h-8 w-8"></i></span>
            <h2 id="customerLogoutTitle" class="mt-5 text-2xl font-extrabold text-slate-900">Ready to leaf for now?</h2>
            <p class="mt-3 text-sm leading-6 text-slate-600">Leaving the garden? You can come back anytime to find your next favorite plant and supplies.</p>
            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                <button id="cancelCustomerLogout" type="button" class="h-11 rounded-xl border border-slate-300 text-sm font-bold text-slate-700">Keep browsing</button>
                <form method="POST" action="{{ route('customer.logout') }}">@csrf<button type="submit" class="h-11 w-full rounded-xl bg-emerald-700 text-sm font-bold text-white hover:bg-emerald-800">Yes, log me out</button></form>
            </div>
        </section>
    </div>
</body>

</html>
