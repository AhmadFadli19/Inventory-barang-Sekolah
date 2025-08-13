<div class="flex flex-1">
            <!--Sidebar-->
            <aside id="sidebar" class="bg-side-nav w-1/2 md:w-1/6 lg:w-1/6 border-r border-side-nav hidden md:block lg:block">

                <ul class="list-reset flex flex-col">
                    <li class=" w-full h-full py-3 px-2 border-b border-light-border {{ request()->is('dashboard') ? 'bg-white' : '' }}">  
                        <a href="/dashboard"
                           class="font-sans font-hairline hover:font-normal text-sm text-nav-item no-underline">
                           <div class="flex items-center justify-between">
                                <i class="fas fa-tachometer-alt float-left mx-2"></i>
                                Dashboard
                                <span><i class="fa fa-angle-right float-right"></i></span>
                            </div>
                        </a>
                    </li>
                    <li class="w-full h-full py-3 px-2 border-b border-light-border {{ request()->is('barangatk') ? 'bg-white' : '' }}">
                        <a href="/barangatk"
                        class="font-sans font-hairline hover:font-normal text-sm text-nav-item no-underline">
                        <div class="flex items-center justify-between">
                            <i class="fa fa-box-open float-left mx-2"></i>
                            Barang Habis Pakai
                            <span><i class="fa fa-angle-right float-right"></i></span>
                        </div>
                        </a>
                    </li>
                    <li class="w-full h-full py-3 px-2 border-b border-light-border {{ request()->is('barangtetap') ? 'bg-white' : '' }}">
                        <a href="/barangtetap"
                           class="font-sans font-hairline hover:font-normal text-sm text-nav-item no-underline">
                           <div class="flex justify-between items-center">
                               <i class="fa fa-box float-left mx-2"></i>
                               Barang Tetap
                            <span><i class="fa fa-angle-right float-right"></i></span>
                            </div>
                        </a>
                    </li>
                    <li class="w-full h-full py-3 px-2 border-b border-light-border {{ request()->is('kategori') ? 'bg-white' : '' }}">
                        <a href="/kategori"
                           class="font-sans font-hairline hover:font-normal text-sm text-nav-item no-underline">
                            <div class="flex justify-between items-center">
                                <i class="fas fa-table float-left mx-2"></i>
                                Daftar Kategori
                            <span><i class="fa fa-angle-right float-right"></i></span>
                            </div> 
                        </a>
                    </li>
                    <li class="w-full h-full bg-red-500 py-3 px-2 border-b border-light-border">
                        <a href="{{ route('logout') }}"
                           class="font-sans font-hairline hover:font-normal text-sm text-nav-item no-underline">
                           <div class="flex items-center text-white">
                               <i class="fa fa-arrow-left float-left mx-2"></i>
                               Logout
                            </div>
                        </a>
                    </li>
                </ul>

                <ul class="absolute hidden md:block lg:block w-full md:w-1/6" style="bottom: 0;">
                    <li class="flex w-full h-full py-3 px-2 border-b border-light-border justify-center bg-gray-700 font-hairline text-white">
                        <p id="hidden">User : Administrator</p>
                    </li>
                </ul>

            </aside>
            <!--/Sidebar-->