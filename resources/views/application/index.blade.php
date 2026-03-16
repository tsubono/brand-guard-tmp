<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anima App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        content: [],
        theme: {
          extend: {
            fontFamily: {
              ui_sans_serif: [
                'ui-sans-serif',
                'system-ui',
                '-apple-system',
                'BlinkMacSystemFont',
                'Segoe UI',
                'Roboto',
                'Helvetica Neue',
                'Arial',
                'Noto Sans',
                'sans-serif',
                'Apple Color Emoji',
                'Segoe UI Emoji',
                'Segoe UI Symbol',
                'Noto Color Emoji'
              ],
              avenir: [
                'Avenir',
                'Helvetica',
                'Arial',
                'sans-serif'
              ],
              material_symbols_outlined: [
                'Material Symbols Outlined'
              ],
              arial: [
                'Arial'
              ],
              material_icons: [
                'Material Icons'
              ],
              apple_system: [
                '-apple-system',
                'BlinkMacSystemFont',
                'Helvetica Neue',
                'Segoe UI',
                'Roboto',
                'system-ui',
                'sans-serif'
              ]
            }
          }
        }
      };
    </script>

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
</head>
<body class="text-slate-900 text-base font-normal bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 min-h-screen font-ui_sans_serif"><div class="bg-transparent"><div class=""><header class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 w-full py-3 shadow-lg"><div class="items-center flex justify-between max-w-[900px] mx-auto px-6"><span class="text-white text-sm font-medium tracking-wide">Online Trademark Registration Service &quot;Cotobox&quot;</span>
                <div class="items-center gap-x-6 flex"><a href="https://support.cotobox.com/" class="text-white items-center gap-x-1 flex hover:text-pink-200 transition-colors"><img src="https://c.animaapp.com/mmg06e45ShyqHB/assets/icon-1.svg" alt="Icon" class="h-4 w-4" />
                        <span class="text-sm font-medium">FAQ</span>
                    </a>
                    <div class="items-center gap-x-3 flex"><button class="text-white text-sm bg-transparent font-medium border px-5 py-1.5 rounded-full border-white hover:bg-white hover:text-purple-600 transition-all">Login</button>
                        <button class="text-purple-600 text-sm bg-white font-medium px-5 py-1.5 rounded-full hover:bg-pink-100 transition-all">Sign Up</button>
                    </div>
                </div>
            </div>
        </header>
        <nav class="sticky bg-white/80 backdrop-blur-md shadow-lg w-full z-50 top-0"><div class="items-center flex justify-between max-w-[900px] mx-auto p-6"><a href="/" class="block"><img src="https://c.animaapp.com/mmg06e45ShyqHB/assets/logo_black-ChI3HNR6.svg" alt="Cotobox" class="h-8 w-auto" />
                </a>
                <!-- Desktop Menu -->
                <div class="items-center gap-x-8 hidden md:flex"><a href="/app/search" class="text-sm font-medium hover:text-purple-600 transition-colors">Search &amp; Apply</a>
                    <a href="/#price-simulation" class="text-sm font-medium hover:text-purple-600 transition-colors">Pricing</a>
                    <a href="/#cases" class="text-sm font-medium hover:text-purple-600 transition-colors">Case Studies</a>
                    <a href="/primer/" class="text-sm font-medium hover:text-purple-600 transition-colors">Trademark Guide</a>
                    <div class="items-start gap-x-2 flex"><div class="items-center flex py-0.5"><img src="https://c.animaapp.com/mmg06e45ShyqHB/assets/icon-2.svg" alt="Icon" class="h-5 w-5" />
                        </div>
                        <div class="gap-x-1 flex flex-col"><a href="tel://0120-959-551" class="text-purple-600 text-xl font-bold tracking-wide"> 0120-959-551 </a>
                            <span class="text-xs text-slate-600">Weekdays 10:00-18:00</span>
                        </div>
                    </div>
                </div>
                <!-- Mobile Hamburger Button -->
                <button id="mobile-menu-button" class="md:hidden text-purple-600 p-2" onclick="toggleMobileMenu()">
                    <span class="text-3xl font-material_icons">menu</span>
                </button>
            </div>
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-purple-200">
                <div class="flex flex-col max-w-[900px] mx-auto px-6 py-4 space-y-4">
                    <a href="/app/search" class="text-sm font-medium hover:text-purple-600 transition-colors py-2">Search &amp; Apply</a>
                    <a href="/#price-simulation" class="text-sm font-medium hover:text-purple-600 transition-colors py-2">Pricing</a>
                    <a href="/#cases" class="text-sm font-medium hover:text-purple-600 transition-colors py-2">Case Studies</a>
                    <a href="/primer/" class="text-sm font-medium hover:text-purple-600 transition-colors py-2">Trademark Guide</a>
                    <div class="items-start gap-x-2 flex py-2 border-t border-purple-100 mt-2 pt-4">
                        <div class="items-center flex py-0.5"><img src="https://c.animaapp.com/mmg06e45ShyqHB/assets/icon-2.svg" alt="Icon" class="h-5 w-5" />
                        </div>
                        <div class="gap-x-1 flex flex-col"><a href="tel://0120-959-551" class="text-purple-600 text-xl font-bold tracking-wide"> 0120-959-551 </a>
                            <span class="text-xs text-slate-600">Weekdays 10:00-18:00</span>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
        <div class=""><div class="w-auto mx-0 px-4 py-8 md:w-[900px] md:mx-auto md:pt-12 md:pb-24 md:px-0"><div class="bg-white/90 backdrop-blur-sm shadow-2xl p-6 rounded-2xl md:p-8"><div class="flex justify-between items-center"><div class="items-center flex"><div class="font-bold items-center gap-x-3 flex"><h1 class="text-2xl bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Overall flow of trademark registration</h1>
                                <div class="text-sm font-normal hidden md:block"></div>
                            </div>
                        </div>
                        <a href="https://support.cotobox.com/process-cotobox" class="text-purple-600 items-center flex hover:text-pink-600 transition-colors"><span class="text-sm font-semibold">Check details</span>
                            <span class="text-2xl text-nowrap font-material_symbols_outlined"> navigate_next </span>
                        </a>
                    </div>
                    <div class="bg-gradient-to-r from-indigo-200 via-purple-200 to-pink-200 h-0.5 w-full my-6"></div>
                    <div class="flex"><div class="w-full"><div class="text-sm font-semibold max-w-none w-full font-arial md:max-w-screen-xl"><div class="flex after:clear-both after:block after:h-0"><div class="relative text-white items-center bg-gradient-to-r from-indigo-500 to-purple-500 flex h-[36px] justify-center text-center w-[220px] mr-2.5 pl-2.5 rounded-r-full shadow-md before:text-white before:block before:text-sm before:font-semibold before:pointer-events-auto before:absolute before:text-center before:visible before:border-l-white before:border-l-[10px] before:border-r-transparent before:border-y-transparent before:border-y-[18px] before:border-solid before:left-0 before:top-0 after:border-l-indigo-500 after:text-white after:block after:text-sm after:font-semibold after:pointer-events-auto after:absolute after:text-center after:translate-x-2.5 after:visible after:border-l-[10px] after:border-r-transparent after:border-y-transparent after:border-y-[18px] after:border-solid after:right-0 after:top-0"><span class="block text-left font-medium">Apply to a patent attorney</span>
                                    </div>
                                    <div class="relative text-slate-600 items-center bg-slate-200 flex h-[36px] justify-center text-center w-[220px] mr-2.5 pl-2.5 rounded-r-full before:text-slate-600 before:block before:text-sm before:font-semibold before:pointer-events-auto before:absolute before:text-center before:visible before:border-l-white before:border-l-[10px] before:border-r-transparent before:border-y-transparent before:border-y-[18px] before:border-solid before:left-0 before:top-0 after:border-l-slate-200 after:text-slate-600 after:block after:text-sm after:font-semibold after:pointer-events-auto after:absolute after:text-center after:translate-x-2.5 after:visible after:border-l-[10px] after:border-r-transparent after:border-y-transparent after:border-y-[18px] after:border-solid after:right-0 after:top-0"><span class="block text-left font-medium">Preparation &amp; Filing</span>
                                    </div>
                                    <div class="relative text-slate-600 items-center bg-slate-200 flex h-[36px] justify-center text-center w-[220px] mr-2.5 pl-2.5 rounded-r-full before:text-slate-600 before:block before:text-sm before:font-semibold before:pointer-events-auto before:absolute before:text-center before:visible before:border-l-white before:border-l-[10px] before:border-r-transparent before:border-y-transparent before:border-y-[18px] before:border-solid before:left-0 before:top-0 after:border-l-slate-200 after:text-slate-600 after:block after:text-sm after:font-semibold after:pointer-events-auto after:absolute after:text-center after:translate-x-2.5 after:visible after:border-l-[10px] after:border-r-transparent after:border-y-transparent after:border-y-[18px] after:border-solid after:right-0 after:top-0"><span class="block text-left font-medium">Examination</span>
                                    </div>
                                    <div class="relative text-slate-600 items-center bg-slate-200 flex h-[36px] justify-center text-center w-[220px] mr-2.5 pl-2.5 rounded-r-full before:text-slate-600 before:block before:text-sm before:font-semibold before:pointer-events-auto before:absolute before:text-center before:visible before:border-l-white before:border-l-[10px] before:border-r-transparent before:border-y-transparent before:border-y-[18px] before:border-solid before:left-0 before:top-0 after:border-l-slate-200 after:text-slate-600 after:block after:text-sm after:font-semibold after:pointer-events-auto after:absolute after:text-center after:translate-x-2.5 after:visible after:border-l-[10px] after:border-r-transparent after:border-y-transparent after:border-y-[18px] after:border-solid after:right-0 after:top-0"><span class="block text-left font-medium">Registration</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex mt-3 gap-2"><div class="text-slate-700 text-xs font-semibold bg-gradient-to-br from-indigo-100 to-purple-100 text-center w-3/12 py-2 rounded-lg">A few minutes min.</div>
                                <div class="text-slate-700 text-xs font-semibold bg-gradient-to-br from-purple-100 to-pink-100 text-center w-3/12 py-2 rounded-lg">1-2 business days min.</div>
                                <div class="text-slate-700 text-xs font-semibold bg-gradient-to-br from-pink-100 to-rose-100 text-center w-3/12 py-2 rounded-lg">Approx. 6 months to 1 year</div>
                                <div class="text-slate-700 text-xs font-semibold bg-gradient-to-br from-rose-100 to-orange-100 text-center w-3/12 py-2 rounded-lg">Approx. 1 week</div>
                            </div>
                            <div class="flex mt-1"><div class="w-3/12"><div class="flex justify-end mr-[-72px]"><div class=""><div class="relative bg-white border-b-purple-500 border-t-purple-500 h-[9px] w-[11px] border-x-transparent border-l border-r before:bg-white before:border-l-purple-400 before:border-t-purple-400 before:bottom-[-5px] before:block before:h-2.5 before:pointer-events-auto before:absolute before:rotate-[54.9999966720907deg] before:visible before:w-2.5 before:border before:border-r-transparent before:border-b-transparent before:border-solid before:scale-x-[1.015426915708856] before:scale-y-[0.9541892199830229] before:left-[76px]"></div>
                                            <div class="items-center inline-flex border border-purple-400 px-2 py-1 rounded-lg border-solid bg-purple-50"><span class="text-2xl block text-nowrap font-material_symbols_outlined text-purple-600">payment</span>
                                                <span class="text-xs font-semibold block ml-1 text-purple-700">Payment (Application fee)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="w-3/12"></div>
                                <div class="w-3/12"><div class="flex justify-end mr-[-184px]"><div class=""><div class="relative bg-white border-b-pink-500 border-t-pink-500 h-[9px] w-[11px] border-x-transparent border-l border-r before:bg-white before:border-l-pink-400 before:border-t-pink-400 before:bottom-[-5px] before:block before:h-2.5 before:pointer-events-auto before:absolute before:rotate-[54.9999966720907deg] before:visible before:w-2.5 before:border before:border-r-transparent before:border-b-transparent before:border-solid before:scale-x-[1.015426915708856] before:scale-y-[0.9541892199830229] before:left-[76px]"></div>
                                            <div class="items-center inline-flex border border-pink-400 px-2 py-1 rounded-lg border-solid bg-pink-50"><span class="text-2xl block text-nowrap font-material_symbols_outlined text-pink-600">payment</span>
                                                <span class="text-xs font-semibold block ml-1 text-pink-700">Payment (Registration fee)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="w-3/12"></div>
                            </div>
                        </div>
                        <div class="h-14 w-1 border-purple-400 pr-6 border-r border-dashed"></div>
                        <div class="w-full ml-4 md:w-[174px]"><div class="text-sm font-semibold max-w-none w-full font-arial md:max-w-screen-xl"><div class="flex after:clear-both after:block after:h-0"><div class="relative text-slate-600 items-center bg-slate-200 flex h-[36px] justify-center text-center w-[220px] mr-2.5 pl-2.5 rounded-r-full before:text-slate-600 before:block before:text-sm before:font-semibold before:pointer-events-auto before:absolute before:text-center before:visible before:border-l-white before:border-l-[10px] before:border-r-transparent before:border-y-transparent before:border-y-[18px] before:border-solid before:left-0 before:top-0 after:border-l-slate-200 after:text-slate-600 after:block after:text-sm after:font-semibold after:pointer-events-auto after:absolute after:text-center after:translate-x-2.5 after:visible after:border-l-[10px] after:border-r-transparent after:border-y-transparent after:border-y-[18px] after:border-solid after:right-0 after:top-0"><span class="block text-left font-medium">Valid period</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex mt-3"><div class="text-slate-700 text-xs w-full py-2">5/10 years valid</div>
                            </div>
                            <div class="flex mt-1"><div class="w-full"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-8"><div class="bg-white/90 backdrop-blur-sm shadow-xl p-6 rounded-2xl md:p-8"><div class="items-start gap-x-3 flex"><div class="text-white font-bold items-center bg-gradient-to-br from-indigo-500 to-purple-500 flex shrink-0 h-8 justify-center text-center w-8 rounded-full shadow-md"> 1 </div>
                            <div class=""><h1 class="font-bold text-xl inline bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Enter the trademark information you want to register <div class="text-purple-500 items-center inline h-5 ml-1 align-middle w-5"><span class="text-2xl font-normal inline-block text-nowrap font-material_icons"> help </span>
                                        <span class="font-semibold ml-1"></span>
                                    </div>
                                </h1>
                            </div>
                        </div>
                        <div class="inline-flex w-[calc(100%_+_48px)] border-purple-200 -ml-6 mt-6 pl-6 pr-0.5 border-b border-solid"><div class="text-purple-600 font-semibold tracking-wide border-purple-600 mr-2 px-3 py-2 border-b-2 border-solid bg-purple-50 rounded-t-lg">Text Trademark</div>
                            <div class="text-slate-500 font-semibold tracking-wide mr-2 px-3 py-2 border-b-2 border-solid border-transparent hover:text-purple-600 transition-colors">Logo Trademark</div>
                        </div>
                        <div class="mt-6"><div class="gap-x-4 block grid-cols-none grid-rows-none md:grid md:grid-cols-2"><div class=""><div class="items-center flex mb-3"><div class="text-sm font-medium text-slate-700">Trademark </div>
                                    </div>
                                    <input type="text" name="standard-character" placeholder="e.g.: Cotobox" class="h-12 w-full border-2 border-purple-200 p-4 rounded-xl focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition-all" />
                                </div>
                                <div class="mt-4 md:mt-0"><div class="items-center flex mb-3"><div class="text-sm font-medium text-slate-700">Pronunciation (not within scope of rights) </div>
                                    </div>
                                    <input type="text" name="yomi" placeholder="e.g.: kotobokkusu" class="h-12 w-full border-2 border-purple-200 p-4 rounded-xl focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition-all" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white/90 backdrop-blur-sm shadow-xl mt-6 p-6 rounded-2xl md:p-8"><div class="items-center flex justify-between"><div class="flex"><div class="text-white font-bold items-center bg-gradient-to-br from-indigo-500 to-purple-500 flex shrink-0 h-8 justify-center text-center w-8 mr-3 rounded-full shadow-md"> 2 </div>
                                <div class="font-bold text-xl bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Select the registration class (category)</div>
                                <div class="text-purple-500 items-center h-5 align-middle w-5 ml-2"><span class="text-2xl inline-block text-nowrap font-material_icons"> help </span>
                                    <span class="font-semibold ml-1"></span>
                                </div>
                            </div>
                            <button class="text-sm items-end bg-gradient-to-r from-purple-500 to-pink-500 text-white gap-x-2 flex font-medium px-5 py-2.5 rounded-full shadow-md hover:shadow-lg hover:from-purple-600 hover:to-pink-600 transition-all"><img src="https://c.animaapp.com/mmg06e45ShyqHB/assets/image-1.svg" alt="Phone icon" class="brightness-0 invert h-4 w-4" />
                                Free class consultation</button>
                        </div>
                        <div class=""><div class="bg-gradient-to-br from-indigo-50 to-purple-50 my-0 p-5 rounded-xl md:my-6"><div class="flex justify-between"><div class="font-medium text-slate-700 mb-3">Search for classes you want to register</div>
                                    <button class="text-purple-600 bg-transparent hidden text-center p-0 hover:text-pink-600 transition-colors md:block">Clear</button>
                                </div>
                                <div class="items-center block justify-between md:flex"><div class="relative items-center block basis-[0%] grow w-full rounded-xl md:flex"><div class="relative"><select name="" class="appearance-none h-12 outline-none text-start w-full border-2 border-purple-200 mr-2.5 p-3 rounded-xl focus:border-purple-500 transition-all md:w-[180px]"><option value="all" class="items-center gap-x-2 gap-y-2">Goods &amp; Services</option>
                                                <option value="goods" class="items-center gap-x-2 gap-y-2">Goods</option>
                                                <option value="service" class="items-center gap-x-2 gap-y-2">Services</option>
                                            </select>
                                            <span class="absolute text-purple-600 text-2xl block pointer-events-none text-nowrap right-5 top-3 font-material_symbols_outlined"> expand_more </span>
                                        </div>
                                        <div class="relative w-full mt-1 md:mt-0"><input type="text" name="" placeholder="cosmetics, education, cafe" class="basis-[0%] grow h-12 outline-none w-full border-2 border-purple-200 p-4 rounded-xl focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all" />
                                        </div>
                                    </div>
                                    <div class="flex justify-between mt-1 md:mt-0"><button class="text-purple-600 bg-transparent block text-center w-[200px] p-0 hover:text-pink-600 transition-colors md:hidden md:w-auto">Clear</button>
                                        <button class="text-white bg-gradient-to-r from-purple-500 to-pink-500 font-medium block h-12 text-center w-[200px] ml-0 px-6 py-3 rounded-full shadow-md hover:shadow-lg hover:from-purple-600 hover:to-pink-600 transition-all md:w-auto md:ml-3">Search</button>
                                    </div>
                                </div>
                            </div>
                            <div class="text-slate-600 font-semibold ml-4 my-5 md:ml-0">Selected classes: <span class="text-purple-600 font-bold selected-count">0</span></div>
                            <div class=""><div class="bg-white border-2 border-purple-100 mb-3 rounded-xl hover:border-purple-300 hover:shadow-md transition-all duration-200">
                                    <button class="items-center flex w-full pt-5 px-5 pb-5 text-left" onclick="toggleAccordion(this)">
                                        <div class="basis-[0%] grow">
                                            <div class="text-slate-800 font-bold mb-2 text-base">Class 1: Chemicals</div>
                                            <div class="text-slate-600 text-sm leading-5">Industrial chemicals, scientific chemicals, agricultural chemicals, etc.</div>
                                        </div>
                                        <div class="text-purple-600 w-10 transition-transform duration-300">
                                            <span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                                        </div>
                                    </button>
                                    <div class="accordion-content hidden px-5 pb-5">
                                        <div class="border-t border-purple-100 pt-4">
                                            <label class="flex items-start gap-3 mb-3 cursor-pointer hover:bg-purple-50 p-3 rounded-lg transition-colors">
                                                <input type="checkbox" class="mt-1 w-5 h-5 accent-purple-500 cursor-pointer rounded" />
                                                <span class="text-sm text-slate-700">Chemical substances for industrial use</span>
                                            </label>
                                            <label class="flex items-start gap-3 mb-3 cursor-pointer hover:bg-purple-50 p-3 rounded-lg transition-colors">
                                                <input type="checkbox" class="mt-1 w-5 h-5 accent-purple-500 cursor-pointer rounded" />
                                                <span class="text-sm text-slate-700">Agricultural chemicals (excluding fungicides)</span>
                                            </label>
                                            <label class="flex items-start gap-3 mb-3 cursor-pointer hover:bg-purple-50 p-3 rounded-lg transition-colors">
                                                <input type="checkbox" class="mt-1 w-5 h-5 accent-purple-500 cursor-pointer rounded" />
                                                <span class="text-sm text-slate-700">Scientific research chemicals</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white border-2 border-purple-100 mb-3 rounded-xl hover:border-purple-300 hover:shadow-md transition-all duration-200">
                                    <button class="items-center flex w-full pt-5 px-5 pb-5 text-left" onclick="toggleAccordion(this)">
                                        <div class="basis-[0%] grow">
                                            <div class="text-slate-800 font-bold mb-2 text-base">Class 2: Paints</div>
                                            <div class="text-slate-600 text-sm leading-5">Paints for printing and art use, etc.</div>
                                        </div>
                                        <div class="text-purple-600 w-10 transition-transform duration-300">
                                            <span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                                        </div>
                                    </button>
                                    <div class="accordion-content hidden px-5 pb-5">
                                        <div class="border-t border-purple-100 pt-4">
                                            <label class="flex items-start gap-3 mb-3 cursor-pointer hover:bg-purple-50 p-3 rounded-lg transition-colors">
                                                <input type="checkbox" class="mt-1 w-5 h-5 accent-purple-500 cursor-pointer rounded" />
                                                <span class="text-sm text-slate-700">Paints for industrial use</span>
                                            </label>
                                            <label class="flex items-start gap-3 mb-3 cursor-pointer hover:bg-purple-50 p-3 rounded-lg transition-colors">
                                                <input type="checkbox" class="mt-1 w-5 h-5 accent-purple-500 cursor-pointer rounded" />
                                                <span class="text-sm text-slate-700">Printing inks and dyes</span>
                                            </label>
                                            <label class="flex items-start gap-3 mb-3 cursor-pointer hover:bg-purple-50 p-3 rounded-lg transition-colors">
                                                <input type="checkbox" class="mt-1 w-5 h-5 accent-purple-500 cursor-pointer rounded" />
                                                <span class="text-sm text-slate-700">Art paints and pigments</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white border-2 border-purple-100 mb-3 pb-5 rounded-xl hover:border-purple-300 hover:shadow-md transition-all"><div class="items-center flex pt-5 px-5"><div class="basis-[0%] grow"><div class="text-slate-700 font-semibold mb-1">Class 31: Grains, Agriculture</div>
                                            <div class="text-slate-600 text-sm leading-5">Unprocessed fresh vegetables and fruits, seeds and natural plants and flowers, live animals, etc.</div>
                                        </div>
                                        <div class="text-purple-600 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white border-2 border-purple-100 mb-3 pb-5 rounded-xl hover:border-purple-300 hover:shadow-md transition-all"><div class="items-center flex pt-5 px-5"><div class="basis-[0%] grow"><div class="text-slate-700 font-semibold mb-1">Class 32: Beers and Beverages</div>
                                            <div class="text-slate-600 text-sm leading-5">Soft drinks, mineral water, beer, etc.</div>
                                        </div>
                                        <div class="text-purple-600 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white border-2 border-purple-100 mb-3 pb-5 rounded-xl hover:border-purple-300 hover:shadow-md transition-all"><div class="items-center flex pt-5 px-5"><div class="basis-[0%] grow"><div class="text-slate-700 font-semibold mb-1">Class 33: Alcoholic Beverages</div>
                                            <div class="text-slate-600 text-sm leading-5">Alcoholic beverages other than beer</div>
                                        </div>
                                        <div class="text-purple-600 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white border-2 border-purple-100 mb-3 pb-5 rounded-xl hover:border-purple-300 hover:shadow-md transition-all"><div class="items-center flex pt-5 px-5"><div class="basis-[0%] grow"><div class="text-slate-700 font-semibold mb-1">Class 34: Tobacco Products</div>
                                            <div class="text-slate-600 text-sm leading-5">Tobacco, smoking apparatus, etc.</div>
                                        </div>
                                        <div class="text-purple-600 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white border-2 border-purple-100 mb-3 pb-5 rounded-xl hover:border-purple-300 hover:shadow-md transition-all"><div class="items-center flex pt-5 px-5"><div class="basis-[0%] grow"><div class="text-slate-700 font-semibold mb-1">Class 35: Advertising and Business Services</div>
                                            <div class="text-slate-600 text-sm leading-5">Advertising revenue businesses, retail (purchasing and selling) businesses, etc.</div>
                                        </div>
                                        <div class="text-purple-600 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white border-2 border-purple-100 mb-3 pb-5 rounded-xl hover:border-purple-300 hover:shadow-md transition-all"><div class="items-center flex pt-5 px-5"><div class="basis-[0%] grow"><div class="text-slate-700 font-semibold mb-1">Class 36: Insurance and Finance Services</div>
                                            <div class="text-slate-600 text-sm leading-5">Financial services, fiscal services, insurance services, real estate transaction services, etc.</div>
                                        </div>
                                        <div class="text-purple-600 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white border-2 border-purple-100 mb-3 pb-5 rounded-xl hover:border-purple-300 hover:shadow-md transition-all"><div class="items-center flex pt-5 px-5"><div class="basis-[0%] grow"><div class="text-slate-700 font-semibold mb-1">Class 37: Construction and Repair Services</div>
                                            <div class="text-slate-600 text-sm leading-5">Construction services, repair services, physically and technically performed services, etc.</div>
                                        </div>
                                        <div class="text-purple-600 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white border-2 border-purple-100 mb-3 pb-5 rounded-xl hover:border-purple-300 hover:shadow-md transition-all"><div class="items-center flex pt-5 px-5"><div class="basis-[0%] grow"><div class="text-slate-700 font-semibold mb-1">Class 38: Telecommunications Services</div>
                                            <div class="text-slate-600 text-sm leading-5">Services for communication/transmission to people, communication platforms, etc.</div>
                                        </div>
                                        <div class="text-purple-600 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white border-2 border-purple-100 mb-3 pb-5 rounded-xl hover:border-purple-300 hover:shadow-md transition-all"><div class="items-center flex pt-5 px-5"><div class="basis-[0%] grow"><div class="text-slate-700 font-semibold mb-1">Class 39: Shipping and Travel Services</div>
                                            <div class="text-slate-600 text-sm leading-5">Transportation services, import/export packaging services, travel arrangement services, etc.</div>
                                        </div>
                                        <div class="text-purple-600 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white border-2 border-purple-100 mb-3 pb-5 rounded-xl hover:border-purple-300 hover:shadow-md transition-all"><div class="items-center flex pt-5 px-5"><div class="basis-[0%] grow"><div class="text-slate-700 font-semibold mb-1">Class 40: Material Treatment Services</div>
                                            <div class="text-slate-600 text-sm leading-5">Printing services, bookbinding, wood/metal processing, sewing, rental services, contract manufacturing, etc.</div>
                                        </div>
                                        <div class="text-purple-600 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white border-2 border-purple-100 mb-3 pb-5 rounded-xl hover:border-purple-300 hover:shadow-md transition-all"><div class="items-center flex pt-5 px-5"><div class="basis-[0%] grow"><div class="text-slate-700 font-semibold mb-1">Class 41: Education and Entertainment Services</div>
                                            <div class="text-slate-600 text-sm leading-5">Education services, arts/creative/video services, sports services, etc.</div>
                                        </div>
                                        <div class="text-purple-600 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white border-2 border-purple-100 mb-3 pb-5 rounded-xl hover:border-purple-300 hover:shadow-md transition-all"><div class="items-center flex pt-5 px-5"><div class="basis-[0%] grow"><div class="text-slate-700 font-semibold mb-1">Class 42: Science and Technology Services</div>
                                            <div class="text-slate-600 text-sm leading-5">Professional services by engineers, programmers, designers, chemists, physicists, etc.</div>
                                        </div>
                                        <div class="text-purple-600 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white border-2 border-purple-100 mb-3 pb-5 rounded-xl hover:border-purple-300 hover:shadow-md transition-all"><div class="items-center flex pt-5 px-5"><div class="basis-[0%] grow"><div class="text-slate-700 font-semibold mb-1">Class 43: Food Services</div>
                                            <div class="text-slate-600 text-sm leading-5">Restaurant operators, hotel/inn management, nursery operations, nursing home management, meeting room rentals, etc.</div>
                                        </div>
                                        <div class="text-purple-600 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white border-2 border-purple-100 mb-3 pb-5 rounded-xl hover:border-purple-300 hover:shadow-md transition-all"><div class="items-center flex pt-5 px-5"><div class="basis-[0%] grow"><div class="text-slate-700 font-semibold mb-1">Class 44: Medical and Vet Services</div>
                                            <div class="text-slate-600 text-sm leading-5">Medical care, beauty care, hygiene care for people and animals, medical services, gardening/agriculture/forestry services</div>
                                        </div>
                                        <div class="text-purple-600 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white border-2 border-purple-100 mb-3 pb-5 rounded-xl hover:border-purple-300 hover:shadow-md transition-all"><div class="items-center flex pt-5 px-5"><div class="basis-[0%] grow"><div class="text-slate-700 font-semibold mb-1">Class 45: Legal and Security Services</div>
                                            <div class="text-slate-600 text-sm leading-5">Personal and social services, matchmaking services, professional services, ceremonial services, security, etc.</div>
                                        </div>
                                        <div class="text-purple-600 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-center mt-6"><button class="text-white text-sm font-bold items-center bg-gradient-to-r from-purple-500 to-pink-500 gap-x-2 flex px-6 py-3 rounded-full shadow-md hover:shadow-lg hover:from-purple-600 hover:to-pink-600 transition-all"><img src="https://c.animaapp.com/mmg06e45ShyqHB/assets/image-1.svg" alt="Phone icon" class="brightness-0 invert h-6 w-6" />
                                    Free class consultation</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<footer class="text-white bg-gradient-to-r from-slate-800 via-slate-700 to-slate-800 pt-12 pb-[180px] px-4 md:pb-24 md:px-0"><div class="w-auto mx-0 md:w-[900px] md:mx-auto"><div class="block md:flex"><div class="basis-auto grow-0 mb-6 md:basis-[0%] md:grow md:mb-0"><p class="text-purple-300 font-bold mb-3">Service</p>
                <div class=""><a href="/app/search/" class="text-sm block mb-2 hover:text-purple-300 transition-colors">Trademark Search</a>
                    <a href="/plan" class="text-sm block mb-2 hover:text-purple-300 transition-colors">Pricing</a>
                    <a href="/flow" class="text-sm block mb-2 hover:text-purple-300 transition-colors">How it work</a>
                    <a href="/testmonials/" class="text-sm block mb-2 hover:text-purple-300 transition-colors">Client testmonials</a>
                    <a href="https://support.cotobox.com/" class="text-sm block mb-2 hover:text-purple-300 transition-colors">FAQ</a>
                </div>
            </div>
            <div class="basis-auto grow-0 mb-6 md:basis-[0%] md:grow md:mb-0"><p class="text-purple-300 font-bold mb-3">Media</p>
                <div class=""><a href="/primer/" class="text-sm block mb-2 hover:text-purple-300 transition-colors">Trademark Introduction</a>
                    <a href="/testmonials/" class="text-sm block mb-2 hover:text-purple-300 transition-colors">Case Studies</a>
                    <a href="https://corp.cotobox.com/news" class="text-sm block mb-2 hover:text-purple-300 transition-colors">News</a>
                </div>
            </div>
            <div class="basis-auto grow-0 mb-6 md:basis-[0%] md:grow md:mb-0"><p class="text-purple-300 font-bold mb-3">Company Information</p>
                <div class=""><a href="https://corp.cotobox.com/company" class="text-sm block mb-2 hover:text-purple-300 transition-colors">Company Information</a>
                    <a href="/commercial" class="text-sm block mb-2 hover:text-purple-300 transition-colors">Notation based on the Specified Commercial Transaction Act</a>
                    <a href="/privacy" class="text-sm block mb-2 hover:text-purple-300 transition-colors">Privacy policy</a>
                    <a href="/terms" class="text-sm block mb-2 hover:text-purple-300 transition-colors">Terms of service</a>
                    <a href="/app/contact" class="text-sm block mb-2 hover:text-purple-300 transition-colors">Contact us</a>
                </div>
            </div>
            <div class="basis-auto grow-0 mb-6 md:basis-[0%] md:grow md:mb-0"><div class="h-12 w-[178px] mt-10 mb-2 md:mt-0"><img src="https://c.animaapp.com/mmg06e45ShyqHB/assets/logo-CDNosySG.svg" class="max-w-full" />
                </div>
                <div class="flex mb-4 gap-3"><a href="https://twitter.com/CotoboxJP" class="block hover:opacity-70 transition-opacity"><img src="https://c.animaapp.com/mmg06e45ShyqHB/assets/image-2.svg" class="max-w-full" />
                    </a>
                    <a href="https://www.facebook.com/cotobox.jp/" class="block hover:opacity-70 transition-opacity"><img src="https://c.animaapp.com/mmg06e45ShyqHB/assets/image-3.svg" class="max-w-full" />
                    </a>
                </div>
                <div class="h-[74px] object-cover w-[140px] mb-6"><img src="https://c.animaapp.com/mmg06e45ShyqHB/assets/isms-DiJ4o8Iy.png" alt="ISMS認証" class="max-w-full" />
                </div>
            </div>
        </div>
        <p class="text-slate-400 text-sm leading-[21px] text-center mt-10 md:mt-20"> Copyright 2019 cotobox Inc. All rights Reserved. </p>
    </div>
</footer>
</div>
</div>
<div class=""><div class=""><div class="fixed text-white flex flex-col min-h-full pointer-events-none w-screen z-[99999] p-0 left-0 top-0 md:w-[600px] md:p-1 md:left-4 md:top-4"></div>
    </div>
    <div class=""><div class="fixed text-white flex flex-col min-h-full pointer-events-none w-screen z-[99999] ml-0 p-0 left-0 top-0 md:ml-[-300px] md:w-[600px] md:p-1 md:left-2/4 md:top-4"></div>
    </div>
    <div class=""><div class="fixed text-white flex flex-col min-h-full pointer-events-none w-screen z-[99999] p-0 left-0 right-auto top-0 md:w-[600px] md:p-1 md:left-auto md:right-4 md:top-4"></div>
    </div>
    <div class=""><div class="fixed text-white flex flex-col-reverse min-h-full pointer-events-none w-screen z-[99999] p-0 left-0 bottom-0 md:w-[600px] md:p-1 md:left-4 md:bottom-4"></div>
    </div>
    <div class=""><div class="fixed text-white flex flex-col-reverse min-h-full pointer-events-none w-screen z-[99999] ml-0 p-0 left-0 bottom-0 md:ml-[-300px] md:w-[600px] md:p-1 md:left-2/4 md:bottom-4"></div>
    </div>
    <div class=""><div class="fixed text-white flex flex-col-reverse min-h-full pointer-events-none w-screen z-[99999] p-0 left-0 right-auto bottom-0 md:w-[600px] md:p-1 md:left-auto md:right-4 md:bottom-4"></div>
    </div>
</div>
<div class="fixed bg-white hidden m-auto top-0 inset-x-0"><div class="relative bg-white h-[1000px] w-screen"><div class="flex justify-center w-full py-6"><button class="absolute text-2xl bg-transparent block text-center text-nowrap p-0 left-4 font-material_symbols_outlined"> arrow_back_ios </button>
            <div class="text-zinc-700 font-semibold tracking-[0.8px] text-center">Class selection</div>
        </div>
        <div class="relative h-[1000px] w-screen"><div class="h-[928px] overflow-x-auto overflow-y-scroll w-full"><div class="bg-zinc-100 my-0 p-4 rounded-bl rounded-br rounded-tl rounded-tr md:my-4"><div class="flex justify-between"><div class="tracking-[0.8px] mb-2">Search for classes you want to register</div>
                        <button class="text-orange-400 bg-transparent hidden text-center p-0 md:block">Clear</button>
                    </div>
                    <div class="items-center block justify-between md:flex"><div class="relative items-center block basis-[0%] grow w-full rounded-sm md:flex"><div class="relative"><select name="" class="appearance-none h-[50px] leading-4 outline-transparent outline-offset-2 outline outline-2 text-start w-full border-gray-200 mr-2.5 p-3 rounded-bl rounded-br rounded-tl rounded-tr md:w-[180px]"><option value="all" class="items-center gap-x-2 min-h-6 min-w-6 gap-y-2 hover:bg-[lab(0_0_0_/_0.1)]">Goods &amp; Services</option>
                                    <option value="goods" class="items-center gap-x-2 min-h-6 min-w-6 gap-y-2 hover:bg-[lab(0_0_0_/_0.1)]">Goods</option>
                                    <option value="service" class="items-center gap-x-2 min-h-6 min-w-6 gap-y-2 hover:bg-[lab(0_0_0_/_0.1)]">Services</option>
                                </select>
                                <span class="absolute text-neutral-800/60 text-2xl block pointer-events-none text-nowrap right-5 top-3 font-material_symbols_outlined"> expand_more </span>
                            </div>
                            <div class="relative w-full mt-1 md:mt-0"><input type="text" name="" placeholder="cosmetics, education, cafe" class="text-neutral-800 basis-[0%] grow h-[50px] outline-transparent outline-offset-2 outline outline-2 w-full border border-gray-200 p-4 rounded-sm border-solid" />
                            </div>
                        </div>
                        <div class="flex justify-between mt-1 md:mt-0"><button class="text-orange-400 bg-transparent block text-center w-[200px] p-0 md:hidden md:w-auto">Clear</button>
                            <button class="bg-white block h-12 text-center w-[200px] border border-neutral-800/20 ml-0 px-4 py-3 rounded-sm md:w-auto md:ml-3">Search</button>
                        </div>
                    </div>
                </div>
                <div class="text-neutral-800/60 font-semibold ml-4 my-4 md:ml-0">Selected classes: 0</div>
                <div class=""><div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 1: Chemicals</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Industrial chemicals, scientific chemicals, agricultural chemicals, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 2: Paints</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Paints for printing and art use, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 3: Cleaning Substances</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Cleaning agents for laundry, cosmetics, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 4: Industrial Oils</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Industrial oils, fuels, solid lubricants, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 5: Pharmaceuticals</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Most pharmaceuticals, veterinary preparations, dietary supplements, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 6: Base Metals</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Base metal (easily oxidizable metal) products, unprocessed metals, semi-processed metals, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 7: Machines</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Machines, machine tools, motors, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 8: Hand Tools</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Hand-operated tools, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 9: Computers and Scientific Devices</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Data processing equipment, software recorded on magnetic media, downloadable software, surveying/life-saving/audio/photographic instruments, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 10: Medical Supplies</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Medical equipment, medical supplies, rubber sanitary products, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 11: Appliances</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Lighting equipment, heating equipment, cooking appliances, steam generators, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 12: Vehicles</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Land vehicles, marine vessels, aircraft and their parts, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 13: Firearms</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Firearms, explosives, fireworks, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 14: Precious Metals</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Precious metals, alloys, precious metal-coated products, watches, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 15: Musical Instruments</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Musical instruments, electronic musical instruments, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 16: Paper Goods</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Paper-based printed materials, paper products, plastic packaging, stationery, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 17: Rubber Products</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Plastics and resins, insulating rubber products, adhesive tapes, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 18: Leather Goods</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Leather goods, synthetic leather goods, travel goods, animal accessories, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 19: Building Materials</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Cement, wood, stone, tombstones, signs, window glass, prefabricated building kits, non-metal materials, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 20: Furniture</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Plastic products, furniture, bedding, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 21: Household Utensils</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Household goods, kitchen utensils, cosmetic utensils, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 22: Ropes and Textile Products</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Rope products, canvas products, stuffing materials, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 23: Yarns and Threads</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Yarns and threads for textiles and knitting, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 24: Textiles</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Textiles (fabrics), textile covers, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 25: Clothing</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Clothes, coats, sweaters, underwear, Japanese clothing, socks, hats, wearable items, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 26: Lace and Embroidery</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Non-precious metal fashion accessories and sewing supplies, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 27: Carpets</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Carpets, mats, wall hangings, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 28: Games and Sporting Goods</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Game equipment, amusement devices, sporting goods, toys, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 29: Meat, Fish, Poultry</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Processed foods, dairy products, vegetable oils and fats, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 30: Coffee, Flour, Rice</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Coffee, bread, rice, confectionery, seasonings, takeaway foods, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 31: Grains, Agriculture</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Unprocessed fresh vegetables and fruits, seeds and natural plants and flowers, live animals, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 32: Beers and Beverages</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Soft drinks, mineral water, beer, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 33: Alcoholic Beverages</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Alcoholic beverages other than beer</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 34: Tobacco Products</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Tobacco, smoking apparatus, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 35: Advertising and Business Services</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Advertising revenue businesses, retail (purchasing and selling) businesses, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 36: Insurance and Finance Services</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Financial services, fiscal services, insurance services, real estate transaction services, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 37: Construction and Repair Services</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Construction services, repair services, physically and technically performed services, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 38: Telecommunications Services</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Services for communication/transmission to people, communication platforms, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 39: Shipping and Travel Services</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Transportation services, import/export packaging services, travel arrangement services, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 40: Material Treatment Services</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Printing services, bookbinding, wood/metal processing, sewing, rental services, contract manufacturing, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 41: Education and Entertainment Services</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Education services, arts/creative/video services, sports services, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 42: Science and Technology Services</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Professional services by engineers, programmers, designers, chemists, physicists, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 43: Food Services</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Restaurant operators, hotel/inn management, nursery operations, nursing home management, meeting room rentals, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 44: Medical and Vet Services</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Medical care, beauty care, hygiene care for people and animals, medical services, gardening/agriculture/forestry services</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-gray-200 mb-2 pb-6 rounded-none border-t border-solid md:rounded-bl md:rounded-br md:rounded-tl md:rounded-tr hover:bg-gray-100"><div class="items-center flex pt-6 px-4"><div class="basis-[0%] grow"><div class="text-zinc-700 font-semibold tracking-[0.8px] mb-1">Class 45: Legal and Security Services</div>
                                <div class="text-zinc-700 text-sm tracking-[0.35px] leading-5">Personal and social services, matchmaking services, professional services, ceremonial services, security, etc.</div>
                            </div>
                            <div class="text-zinc-700 w-10"><span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button name="" class="fixed text-white text-sm font-bold items-center bg-orange-400 flex h-12 tracking-[1.68px] leading-5 text-center w-[343px] px-4 py-3 rounded-lg bottom-3 inset-x-4 md:w-[1248px] hover:bg-red-500"><div class="text-left w-full"><div class="items-center flex"><span class="block leading-6 text-center w-full">Done</span>
                    </div>
                </div>
            </button>
        </div>
    </div>
</div>
<div class="fixed hidden z-[9999] inset-0"><div class="absolute items-center bg-neutral-800/60 flex flex-col justify-center inset-0"></div>
    <div class="absolute bg-white hidden max-w-[337.5px] m-auto rounded-lg inset-x-6 inset-y-0 md:max-w-[620px] md:inset-x-0"><button class="absolute text-white font-bold bg-transparent block text-center p-0 right-0 -top-8"><span class="text-2xl font-normal inline-block text-left text-nowrap font-material_icons"> close </span>
        </button>
    </div>
</div>
<div class="fixed hidden z-[9999] inset-0"><div class="absolute items-center bg-neutral-800/60 flex flex-col justify-center inset-0"></div>
    <div class="absolute bg-white hidden max-w-[337.5px] m-auto rounded-lg inset-x-6 inset-y-0 md:max-w-[620px] md:inset-x-0"><button class="absolute text-white font-bold bg-transparent block text-center p-0 right-0 -top-8"><span class="text-2xl font-normal inline-block text-left text-nowrap font-material_icons"> close </span>
        </button>
    </div>
</div>
</div>
<img alt="" role="presentation" class="absolute aspect-[auto_1_/_1] h-px max-w-full w-px top-0" />

<script>
  function toggleAccordion(button) {
    const accordionItem = button.parentElement;
    const content = accordionItem.querySelector('.accordion-content');
    const icon = button.querySelector('.font-material_symbols_outlined').parentElement;

    content.classList.toggle('hidden');

    if (content.classList.contains('hidden')) {
      icon.style.transform = 'rotate(0deg)';
    } else {
      icon.style.transform = 'rotate(180deg)';
    }
  }

  function updateClassBorder(classContainer) {
    const checkboxes = classContainer.querySelectorAll('input[type="checkbox"]');
    const hasChecked = Array.from(checkboxes).some(cb => cb.checked);

    if (hasChecked) {
      classContainer.classList.remove('border-purple-100');
      classContainer.classList.add('border-purple-500', 'border-4', 'shadow-lg');
    } else {
      classContainer.classList.remove('border-purple-500', 'border-4', 'shadow-lg');
      classContainer.classList.add('border-purple-100');
    }

    updateSelectedCount();
  }

  function updateSelectedCount() {
    const allCheckboxes = document.querySelectorAll('input[type="checkbox"]');
    const checkedCount = Array.from(allCheckboxes).filter(cb => cb.checked).length;
    const countElement = document.querySelector('.selected-count');
    if (countElement) {
      countElement.textContent = checkedCount;
    }
  }

  document.addEventListener('DOMContentLoaded', function() {
    const allCheckboxes = document.querySelectorAll('input[type="checkbox"]');

    allCheckboxes.forEach(checkbox => {
      checkbox.addEventListener('change', function() {
        const classContainer = this.closest('.bg-white.border-2');
        if (classContainer) {
          updateClassBorder(classContainer);
        }
      });
    });
  });

  function toggleMobileMenu() {
    const mobileMenu = document.getElementById('mobile-menu');
    const menuButton = document.getElementById('mobile-menu-button');
    const icon = menuButton.querySelector('span');

    if (mobileMenu.classList.contains('hidden')) {
      mobileMenu.classList.remove('hidden');
      icon.textContent = 'close';
    } else {
      mobileMenu.classList.add('hidden');
      icon.textContent = 'menu';
    }
  }
</script>
</body>

</html>
