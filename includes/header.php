<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indomaret</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="/indomaret/assets/style.css">
</head>

<body class="bg-gray-50">

    <button data-drawer-target="default-sidebar" data-drawer-toggle="default-sidebar" aria-controls="default-sidebar" type="button" class="inline-flex items-center p-2 mt-2 ms-3 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600">
        <span class="sr-only">Open sidebar</span>
        <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path clip-rule="evenodd" fill-rule="evenodd" d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z"></path>
        </svg>
    </button>

    <aside id="default-sidebar" class="fixed m-3 z-40 w-60 rounded-md h-screen overflow-hidden transition-transform -translate-x-full sm:translate-x-0" aria-label="Sidebar">
        <div class="h-full pt-6 dark:bg-white">
            <a href="https://flowbite.com/" class="flex items-center ps-2.5 mb-6">
                <img src="https://flowbite.com/docs/images/logo.svg" class="h-6 me-3 sm:h-7" alt="Flowbite Logo" />
                <span class="self-center text-xl font-semibold whitespace-nowrap dark:text-black">Flowbite</span>
            </a>
            <hr class="text-gray-200 mx-2.5 mb-7">
            <ul class="space-y-2 font-medium">
                <p class="px-3 py-0.5 font-bold text-gray-400 text-[13px] uppercase">Menu</p>
                <li>
                    <a href="/indomaret/pages/dashboard.php" class="flex items-center px-5.5 py-1.5 text-black hover:bg-pink-100 hover:text-black group">
                        <svg class="size-5" viewBox="-1 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M14.75 15.75V11.75M0.75 10.24V12.75C0.75 16.05 0.75 17.7 1.775 18.725C2.8 19.75 4.45 19.75 7.75 19.75H11.75C15.05 19.75 16.7 19.75 17.725 18.725C18.75 17.7 18.75 16.05 18.75 12.75V10.24C18.75 8.558 18.75 7.718 18.394 6.99C18.038 6.262 17.374 5.746 16.048 4.714L14.048 3.159C11.983 1.553 10.95 0.75 9.75 0.75C8.55 0.75 7.517 1.553 5.452 3.159L3.452 4.714C2.125 5.746 1.462 6.262 1.106 6.99C0.75 7.718 0.75 8.558 0.75 10.24Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="/indomaret/pages/cashiers/list.php" class="flex items-center px-5.5 py-1.5 text-black hover:bg-pink-100 hover:text-black group">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M21 19.75C21 17.66 19.33 14.682 17 14.023M15 19.75C15 17.099 12.314 13.75 9 13.75C5.686 13.75 3 17.099 3 19.75M15 10.25C15.7956 10.25 16.5587 9.93393 17.1213 9.37132C17.6839 8.80871 18 8.04565 18 7.25C18 6.45435 17.6839 5.69129 17.1213 5.12868C16.5587 4.56607 15.7956 4.25 15 4.25M12 7.25C12 8.04565 11.6839 8.80871 11.1213 9.37132C10.5587 9.93393 9.79565 10.25 9 10.25C8.20435 10.25 7.44129 9.93393 6.87868 9.37132C6.31607 8.80871 6 8.04565 6 7.25C6 6.45435 6.31607 5.69129 6.87868 5.12868C7.44129 4.56607 8.20435 4.25 9 4.25C9.79565 4.25 10.5587 4.56607 11.1213 5.12868C11.6839 5.69129 12 6.45435 12 7.25Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                        <span class="flex-1 ms-3 whitespace-nowrap">Cashiers</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center px-5.5 py-1.5 text-black hover:bg-pink-100 hover:text-black group">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3.32298 13.011C3.67298 10.009 4.18598 7.758 4.66098 6.159C5.04998 4.847 5.24498 4.191 6.04298 3.596C6.84098 3.001 7.65698 3 9.28898 3H14.711C16.343 3 17.159 3 17.957 3.596C18.755 4.191 18.95 4.847 19.339 6.159C19.814 7.758 20.326 10.009 20.677 13.011C21.089 16.55 21.296 18.319 20.103 19.659C18.909 21 16.976 21 13.108 21H10.892C7.02398 21 5.08998 21 3.89698 19.66C2.70398 18.32 2.91098 16.55 3.32298 13.011Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M9 7C9 7.79565 9.31607 8.55871 9.87868 9.12132C10.4413 9.68393 11.2044 10 12 10C12.7956 10 13.5587 9.68393 14.1213 9.12132C14.6839 8.55871 15 7.79565 15 7" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap">Products</span>
                    </a>
                </li>
                <p class="px-3 py-0.5 pt-1.5 font-bold text-gray-400 text-[13px] uppercase">Financial</p>
                <li>
                    <a href="#" class="flex items-center px-5.5 py-1.5 text-black hover:bg-pink-100 hover:text-black group">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.5 4H5.5C4.94772 4 4.5 4.44772 4.5 5V21C4.5 21.5523 4.94772 22 5.5 22H18.5C19.0523 22 19.5 21.5523 19.5 21V5C19.5 4.44772 19.0523 4 18.5 4Z" stroke="black" stroke-width="2" stroke-linejoin="round" />
                            <path d="M9 2V5M15 2V5M8 9.5H16M8 13.5H14M8 17.5H12" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                        <span class="flex-1 ms-3 whitespace-nowrap">Transactions</span>
                    </a>
                </li>
                <p class="px-3 py-0.5 pt-1.5 font-bold text-gray-400 text-[13px] uppercase">tools</p>
                <li>
                    <a href="#" class="flex items-center px-5.5 py-1.5 text-black hover:bg-pink-100 hover:text-black group">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19.875 6.26996C20.2183 6.46582 20.5034 6.74941 20.7011 7.09171C20.8988 7.434 21.002 7.82269 21 8.21796V15.502C21 16.311 20.557 17.057 19.842 17.45L13.092 21.72C12.7573 21.9036 12.3817 21.9999 12 21.9999C11.6183 21.9999 11.2427 21.9036 10.908 21.72L4.158 17.45C3.80851 17.2584 3.51676 16.9766 3.31311 16.634C3.10945 16.2914 3.00133 15.9005 3 15.502V8.21696C3 7.40796 3.443 6.66296 4.158 6.26996L10.908 2.28996C11.2525 2.09999 11.6396 2.00037 12.033 2.00037C12.4264 2.00037 12.8135 2.09999 13.158 2.28996L19.908 6.26996H19.875Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M9 12C9 12.7956 9.31607 13.5587 9.87868 14.1213C10.4413 14.6839 11.2044 15 12 15C12.7956 15 13.5587 14.6839 14.1213 14.1213C14.6839 13.5587 15 12.7956 15 12C15 11.2044 14.6839 10.4413 14.1213 9.87868C13.5587 9.31607 12.7956 9 12 9C11.2044 9 10.4413 9.31607 9.87868 9.87868C9.31607 10.4413 9 11.2044 9 12Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                        <span class="flex-1 ms-3 whitespace-nowrap">Settings</span>
                    </a>
                </li>
            </ul>
        </div>
    </aside>