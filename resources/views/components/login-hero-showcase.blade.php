<style>
@media (prefers-reduced-motion: reduce) { .anim-float, .anim-float-delayed, .anim-float-slow, .anim-twinkle, .anim-bounce-pin, .anim-dash, .anim-donut, .step-node-1, .step-node-2, .step-node-3, .step-node-4, .step-node-5, .bar-item { animation: none; } }
        /* Hero Showcase Animations */
        .hero-stage {
            background: radial-gradient(circle at 50% 44%, #22668D 0%, #1A5273 48%, #00344D 100%);
            color: #163A50;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        @keyframes float-delayed {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-12px); }
        }
        @keyframes float-subtle {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }
        @keyframes twinkle {
            0%, 100% { opacity: 0.35; transform: scale(0.85) rotate(0deg); }
            50% { opacity: 1; transform: scale(1.15) rotate(12deg); }
        }
        @keyframes pulse-step {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(247, 183, 71, 0.75);
                transform: scale(1);
            }
            50% {
                box-shadow: 0 0 0 10px rgba(247, 183, 71, 0);
                transform: scale(1.18);
            }
        }
        @keyframes bounce-pin {
            0%, 100% { transform: translateY(0px); }
            45% { transform: translateY(-7px); }
            60% { transform: translateY(-3px); }
        }
        @keyframes bar-grow {
            0%, 100% { transform: scaleY(0.45); }
            50% { transform: scaleY(1); }
        }
        @keyframes dash-flow {
            0% { stroke-dashoffset: 48; }
            100% { stroke-dashoffset: 0; }
        }
        @keyframes donut-pulse {
            0%, 100% { transform: rotate(0deg) scale(1); }
            50% { transform: rotate(10deg) scale(1.03); }
        }
        .anim-float { animation: float 5.5s ease-in-out infinite; }
        .anim-float-delayed { animation: float-delayed 6.2s ease-in-out infinite; animation-delay: 1.2s; }
        .anim-float-slow { animation: float-subtle 4.8s ease-in-out infinite; }
        .anim-twinkle {
            animation: twinkle 3.2s ease-in-out infinite;
            transform-box: fill-box;
            transform-origin: center;
        }
        .anim-bounce-pin { animation: bounce-pin 2.4s ease-in-out infinite; }
        .anim-dash {
            stroke-dasharray: 6 6;
            animation: dash-flow 2.5s linear infinite;
        }
        .anim-donut {
            animation: donut-pulse 6s ease-in-out infinite;
            transform-origin: center;
        }
        .step-node-1 { animation: pulse-step 4s ease-in-out infinite; animation-delay: 0s; }
        .step-node-2 { animation: pulse-step 4s ease-in-out infinite; animation-delay: 0.8s; }
        .step-node-3 { animation: pulse-step 4s ease-in-out infinite; animation-delay: 1.6s; }
        .step-node-4 { animation: pulse-step 4s ease-in-out infinite; animation-delay: 2.4s; }
        .step-node-5 { animation: pulse-step 4s ease-in-out infinite; animation-delay: 3.2s; }
        .bar-item {
            transform-origin: bottom;
            animation: bar-grow 3.2s ease-in-out infinite;
        }
        .ticket-card {
            position: relative;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
        }
        .ticket-wrapper:hover .ticket-card {
            transform: translateX(-18px) scale(1.05);
            box-shadow: 0 20px 30px -10px rgba(0, 0, 0, 0.45);
        }
        .ticket-notch-left::before {
            content: '';
            position: absolute;
            left: -7px;
            top: 50%;
            transform: translateY(-50%);
            width: 14px;
            height: 14px;
            border-radius: 9999px;
            background-color: #1A5273;
        }
        .ticket-notch-right::after {
            content: '';
            position: absolute;
            right: -7px;
            top: 50%;
            transform: translateY(-50%);
            width: 14px;
            height: 14px;
            border-radius: 9999px;
            background-color: #1A5273;
        }
        .parallax-layer {
            transition: transform 0.18s ease-out;
            will-change: transform;
        }
        .phone-glow {
            box-shadow: 0 0 38px rgba(142, 205, 221, 0.30), 0 24px 45px rgba(0, 52, 77, 0.65);
        }
        .hero-pop-browser,
        .hero-pop-phone,
        .hero-pop-float {
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
        }
        .hero-pop-browser:hover {
            box-shadow: 0 36px 72px rgba(0, 26, 40, 0.65);
        }
        .hero-pop-phone:hover {
            box-shadow: 0 0 46px rgba(142, 205, 221, 0.45), 0 32px 60px rgba(0, 26, 40, 0.72);
        }
        .hero-pop-float:hover {
            box-shadow: 0 22px 36px -8px rgba(0, 26, 40, 0.50);
        }
</style>

                    <div id="stage" class="hero-stage relative h-[270px] w-full flex items-center justify-center overflow-hidden rounded-xl select-none">

                        <!-- Background Decorative Layer (Parallax: subtle) -->
                        <div class="parallax-layer absolute inset-0 pointer-events-none" data-parallax="12">
                            <svg class="absolute -top-12 -right-12 w-72 h-72 opacity-20" viewBox="0 0 200 200" fill="none">
                                <defs>
                                    <pattern id="diagStripes" width="12" height="12" patternTransform="rotate(45 0 0)" patternUnits="userSpaceOnUse">
                                        <line x1="0" y1="0" x2="0" y2="12" stroke="#7ec8e3" stroke-width="3" />
                                    </pattern>
                                </defs>
                                <circle cx="100" cy="100" r="90" fill="url(#diagStripes)" />
                            </svg>
                            <svg class="absolute -bottom-16 -left-16 w-64 h-64 opacity-15" viewBox="0 0 200 200" fill="none">
                                <circle cx="100" cy="100" r="85" fill="url(#diagStripes)" />
                            </svg>
                            <div class="absolute -bottom-24 -right-16 w-72 h-72 rounded-full border-[3px] border-[#4ca6c8]/20"></div>
                        </div>

                        <!-- Responsive Scaled Scene Wrapper (1280x680 virtual canvas) -->
                        <div id="scene-wrapper" class="relative w-[1280px] h-[680px] shrink-0 origin-center">

                            <!-- FLOATING DECORATIVE ACCENTS -->
                            <svg class="parallax-layer absolute inset-0 w-full h-full pointer-events-none z-0" data-parallax="18" viewBox="0 0 1280 680" fill="none">
                                <g class="anim-twinkle" style="animation-delay: 0s;">
                                    <path d="M525 82 L529 92 L540 93 L531 100 L534 111 L525 105 L516 111 L519 100 L510 93 L521 92 Z" fill="#f7c45f" />
                                </g>
                                <g class="anim-twinkle" style="animation-delay: 1.1s;">
                                    <path d="M245 142 L248 148 L255 149 L250 153 L251 160 L245 156 L239 160 L240 153 L235 149 L242 148 Z" fill="#89c9e2" />
                                </g>
                                <g class="anim-twinkle" style="animation-delay: 0.6s;">
                                    <path d="M495 595 L498 602 L506 603 L500 608 L502 615 L495 611 L488 615 L490 608 L484 603 L492 602 Z" fill="#f7c45f" />
                                </g>
                                <g class="anim-twinkle" style="animation-delay: 1.8s;">
                                    <path d="M956 546 L960 555 L970 556 L962 562 L964 571 L956 566 L948 571 L950 562 L942 556 L952 555 Z" stroke="#f7c45f" stroke-width="2" fill="none" />
                                </g>
                                <circle cx="422" cy="92" r="9" stroke="#89c9e2" stroke-width="2.5" opacity="0.7" />
                                <circle cx="266" cy="186" r="7" stroke="#f7c45f" stroke-width="2" opacity="0.85" />
                                <circle cx="870" cy="596" r="10" stroke="#89c9e2" stroke-width="2.5" opacity="0.75" />
                                <circle cx="1186" cy="128" r="22" stroke="#89c9e2" stroke-width="2.5" opacity="0.25" />
                                <circle cx="792" cy="52" r="4" fill="#89c9e2" opacity="0.8" />
                                <circle cx="1055" cy="142" r="3.5" fill="#ffffff" opacity="0.8" />
                                <circle cx="1044" cy="145" r="3.5" fill="#89c9e2" opacity="0.8" />
                                <g stroke="#89c9e2" stroke-width="2.5" stroke-linecap="round" opacity="0.7">
                                    <line x1="196" y1="178" x2="196" y2="190" />
                                    <line x1="190" y1="184" x2="202" y2="184" />
                                </g>
                                <g stroke="#f7c45f" stroke-width="2.5" stroke-linecap="round" opacity="0.85">
                                    <line x1="322" y1="238" x2="322" y2="252" />
                                    <line x1="315" y1="245" x2="329" y2="245" />
                                </g>
                                <path d="M890 50 C935 55, 950 92, 946 135" stroke="#f7c45f" stroke-width="3" stroke-linecap="round" class="anim-dash" />
                                <path d="M936 125 L946 138 L956 125" stroke="#f7c45f" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M1100 160 L1018 176" stroke="#89c9e2" stroke-width="2.5" stroke-linecap="round" class="anim-dash" />
                                <path d="M1029 165 L1016 176 L1032 184" stroke="#89c9e2" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M280 555 C308 598, 355 612, 390 606" stroke="#f7c45f" stroke-width="3" stroke-linecap="round" class="anim-dash" />
                                <path d="M377 596 L392 606 L380 618" stroke="#f7c45f" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M902 582 C950 605, 995 588, 1018 545" stroke="#f7c45f" stroke-width="3" stroke-linecap="round" class="anim-dash" />
                                <path d="M1004 549 L1019 542 L1022 558" stroke="#f7c45f" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>

                            <!-- 1. LEFT SIDE: FANNED STACK OF 5 INTERACTIVE TICKETS -->
                            <div class="parallax-layer absolute left-[88px] top-[212px] z-20 flex flex-col gap-0" data-parallax="28">
                                <div class="ticket-wrapper anim-float-slow cursor-pointer -mb-3" style="animation-delay: 0s;">
                                    <div class="ticket-card flex items-stretch w-[220px] h-[64px] rounded-xl shadow-xl -rotate-12 bg-white overflow-visible">
                                        <div class="ticket-notch-left relative w-[52px] bg-[#95c7db] rounded-l-xl flex items-center justify-center border-r-2 border-dashed border-[#6fa9c2]">
                                            <svg class="w-6 h-6 text-[#eaf6fb]" fill="currentColor" viewBox="0 0 24 24">
                                                <circle cx="12" cy="8" r="4" /><path d="M4 20c0-4 3.6-6 8-6s8 2 8 6" />
                                            </svg>
                                        </div>
                                        <div class="flex-1 px-3 py-2 flex flex-col justify-center">
                                            <span class="text-[14px] font-bold text-[#0f293c] leading-tight">Organisasi</span>
                                            <div class="mt-1.5 flex items-center gap-1.5">
                                                <span class="h-1.5 w-10 rounded-full bg-[#cfe3ee]"></span>
                                                <span class="h-1.5 w-6 rounded-full bg-[#e3eff5]"></span>
                                            </div>
                                        </div>
                                        <div class="ticket-notch-right relative w-[42px] bg-[#f7b747] rounded-r-xl border-l-2 border-dashed border-[#e09c2b]"></div>
                                    </div>
                                </div>
                                <div class="ticket-wrapper anim-float-slow cursor-pointer -mb-3 -ml-4" style="animation-delay: 0.4s;">
                                    <div class="ticket-card flex items-stretch w-[220px] h-[64px] rounded-xl shadow-xl -rotate-6 bg-white overflow-visible">
                                        <div class="ticket-notch-left relative w-[52px] bg-[#8fc3d8] rounded-l-xl flex items-center justify-center border-r-2 border-dashed border-[#6fa9c2]">
                                            <svg class="w-6 h-6 text-[#eaf6fb]" fill="currentColor" viewBox="0 0 24 24">
                                                <circle cx="12" cy="8" r="4" /><path d="M4 20c0-4 3.6-6 8-6s8 2 8 6" />
                                            </svg>
                                        </div>
                                        <div class="flex-1 px-3 py-2 flex flex-col justify-center">
                                            <span class="text-[14px] font-bold text-[#0f293c] leading-tight">Prestasi</span>
                                            <div class="mt-1.5 flex items-center gap-1.5">
                                                <span class="h-1.5 w-12 rounded-full bg-[#cfe3ee]"></span>
                                                <span class="h-1.5 w-5 rounded-full bg-[#f7b747]/70"></span>
                                            </div>
                                        </div>
                                        <div class="ticket-notch-right relative w-[42px] bg-[#f7b747] rounded-r-xl border-l-2 border-dashed border-[#e09c2b]"></div>
                                    </div>
                                </div>
                                <div class="ticket-wrapper anim-float-slow cursor-pointer -mb-3 -ml-5" style="animation-delay: 0.8s;">
                                    <div class="ticket-card flex items-stretch w-[224px] h-[64px] rounded-xl shadow-xl rotate-0 bg-white overflow-visible">
                                        <div class="ticket-notch-left relative w-[52px] bg-[#8cc0d6] rounded-l-xl flex items-center justify-center border-r-2 border-dashed border-[#6fa9c2]">
                                            <svg class="w-6 h-6 text-[#eaf6fb]" fill="currentColor" viewBox="0 0 24 24">
                                                <circle cx="12" cy="8" r="4" /><path d="M4 20c0-4 3.6-6 8-6s8 2 8 6" />
                                            </svg>
                                        </div>
                                        <div class="flex-1 px-3 py-2 flex flex-col justify-center">
                                            <span class="text-[14px] font-bold text-[#0f293c] leading-tight">Kepanitiaan</span>
                                            <div class="mt-1.5 flex items-center gap-1.5">
                                                <span class="h-1.5 w-8 rounded-full bg-[#cfe3ee]"></span>
                                                <span class="h-1.5 w-8 rounded-full bg-[#e3eff5]"></span>
                                            </div>
                                        </div>
                                        <div class="ticket-notch-right relative w-[42px] bg-[#f7b747] rounded-r-xl border-l-2 border-dashed border-[#e09c2b]"></div>
                                    </div>
                                </div>
                                <div class="ticket-wrapper anim-float-slow cursor-pointer -mb-3 -ml-3" style="animation-delay: 1.2s;">
                                    <div class="ticket-card flex items-stretch w-[224px] h-[64px] rounded-xl shadow-xl rotate-6 bg-white overflow-visible">
                                        <div class="ticket-notch-left relative w-[52px] bg-[#89bdd4] rounded-l-xl flex items-center justify-center border-r-2 border-dashed border-[#6fa9c2]">
                                            <svg class="w-6 h-6 text-[#eaf6fb]" fill="currentColor" viewBox="0 0 24 24">
                                                <circle cx="12" cy="8" r="4" /><path d="M4 20c0-4 3.6-6 8-6s8 2 8 6" />
                                            </svg>
                                        </div>
                                        <div class="flex-1 px-3 py-2 flex flex-col justify-center">
                                            <span class="text-[14px] font-bold text-[#0f293c] leading-tight">Pelatihan</span>
                                            <div class="mt-1.5 flex items-center gap-1.5">
                                                <span class="h-2 w-5 rounded bg-[#f7b747]"></span>
                                                <span class="h-1.5 w-10 rounded-full bg-[#cfe3ee]"></span>
                                            </div>
                                        </div>
                                        <div class="ticket-notch-right relative w-[42px] bg-[#f7b747] rounded-r-xl border-l-2 border-dashed border-[#e09c2b]"></div>
                                    </div>
                                </div>
                                <div class="ticket-wrapper anim-float-slow cursor-pointer ml-2" style="animation-delay: 1.6s;">
                                    <div class="ticket-card flex items-stretch w-[224px] h-[66px] rounded-xl shadow-2xl rotate-12 bg-white overflow-visible">
                                        <div class="ticket-notch-left relative w-[52px] bg-[#84b9d1] rounded-l-xl flex items-center justify-center border-r-2 border-dashed border-[#6fa9c2]">
                                            <svg class="w-6 h-6 text-[#eaf6fb]" fill="currentColor" viewBox="0 0 24 24">
                                                <circle cx="12" cy="8" r="4" /><path d="M4 20c0-4 3.6-6 8-6s8 2 8 6" />
                                            </svg>
                                        </div>
                                        <div class="flex-1 px-3 py-2 flex flex-col justify-center">
                                            <span class="text-[14px] font-bold text-[#0f293c] leading-tight">Lomba</span>
                                            <div class="mt-1.5 flex items-center gap-1.5">
                                                <span class="h-2 w-6 rounded bg-[#f7b747]"></span>
                                                <span class="h-1.5 w-9 rounded-full bg-[#cfe3ee]"></span>
                                            </div>
                                        </div>
                                        <div class="ticket-notch-right relative w-[42px] bg-[#f7b747] rounded-r-xl border-l-2 border-dashed border-[#e09c2b]"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- 2. CENTER MAIN BROWSER WINDOW -->
                            <div class="parallax-layer absolute left-[340px] top-[98px] z-10" data-parallax="16">
                                <div class="anim-float">
                                    <div class="hero-pop-browser cursor-pointer hover:-translate-y-2 hover:scale-[1.03] w-[576px] rounded-[22px] bg-[#f7fbfe] shadow-[0_28px_60px_rgba(4,16,28,0.55)] -rotate-3 overflow-hidden border border-white/60">
                                        <div class="h-10 bg-[#94c8dc] px-5 flex items-center gap-2">
                                            <span class="w-3 h-3 rounded-full bg-white/95"></span>
                                            <span class="w-3 h-3 rounded-full bg-white/95"></span>
                                            <span class="w-3 h-3 rounded-full bg-white/95"></span>
                                        </div>
                                        <div class="p-5">
                                            <div class="flex items-center justify-between gap-3 mb-4">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-9 h-9 rounded-lg bg-[#e2f0f7] flex items-center justify-center shrink-0">
                                                        <svg class="w-6 h-6 text-[#1a4d6e]" viewBox="0 0 24 24" fill="currentColor">
                                                            <path d="M12 5.5C9.8 4.2 6.5 3.8 3.5 4.6C3.2 4.7 3 5 3 5.3V17.8C3 18.2 3.4 18.5 3.8 18.4C6.6 17.7 9.6 18 11.6 19.3V5.5H12ZM12.4 5.5V19.3C14.4 18 17.4 17.7 20.2 18.4C20.6 18.5 21 18.2 21 17.8V5.3C21 5 20.8 4.7 20.5 4.6C17.5 3.8 14.2 4.2 12.4 5.5Z" />
                                                        </svg>
                                                    </div>
                                                    <h2 class="text-[16.5px] font-extrabold text-[#0f293c] tracking-tight">
                                                        Sistem Pemantauan Aktivitas &amp; Prestasi Mahasiswa
                                                    </h2>
                                                </div>
                                                <div class="w-16 h-4 rounded-full bg-[#f7b747] shrink-0 shadow-sm"></div>
                                            </div>
                                            <div class="relative rounded-2xl bg-[#eaf4f9] px-6 pt-9 pb-5 mb-4 border border-[#d6e8f2]">
                                                <div class="absolute top-3 left-[118px] w-14 h-2.5 rounded-full bg-[#1d5377]"></div>
                                                <div class="absolute top-3 right-[122px] w-14 h-2.5 rounded-full bg-[#8dc3d9]"></div>
                                                <div class="relative flex items-center justify-between">
                                                    <div class="absolute left-4 right-4 top-3.5 border-t-2 border-dashed border-[#4e7f9c] z-0"></div>
                                                    <div class="relative z-10 flex flex-col items-center">
                                                        <div class="step-node-1 w-7 h-7 rounded-full bg-[#f7b747] border-[3px] border-[#153f59] flex items-center justify-center">
                                                            <span class="w-2 h-2 rounded-full bg-white"></span>
                                                        </div>
                                                        <span class="mt-2 text-[11px] font-bold text-[#143a52]">Registrasi</span>
                                                    </div>
                                                    <div class="relative z-10 flex flex-col items-center">
                                                        <div class="step-node-2 w-7 h-7 rounded-full bg-[#f7b747] border-[3px] border-[#153f59] flex items-center justify-center">
                                                            <span class="w-2 h-2 rounded-full bg-white"></span>
                                                        </div>
                                                        <span class="mt-2 text-[11px] font-bold text-[#143a52]">Aktivitas</span>
                                                    </div>
                                                    <div class="relative z-10 flex flex-col items-center">
                                                        <div class="step-node-3 w-7 h-7 rounded-full bg-[#f7b747] border-[3px] border-[#153f59] flex items-center justify-center">
                                                            <span class="w-2 h-2 rounded-full bg-white"></span>
                                                        </div>
                                                        <span class="mt-2 text-[11px] font-bold text-[#143a52]">Pencapaian</span>
                                                    </div>
                                                    <div class="relative z-10 flex flex-col items-center">
                                                        <div class="step-node-4 w-7 h-7 rounded-full bg-[#f7b747] border-[3px] border-[#153f59] flex items-center justify-center">
                                                            <span class="w-2 h-2 rounded-full bg-white"></span>
                                                        </div>
                                                        <span class="mt-2 text-[11px] font-bold text-[#143a52]">Verifikasi</span>
                                                    </div>
                                                    <div class="relative z-10 flex flex-col items-center">
                                                        <svg class="anim-bounce-pin absolute -top-8 w-6 h-7 text-[#f59e0b] drop-shadow" viewBox="0 0 24 28" fill="currentColor">
                                                            <path d="M12 0C5.9 0 1 4.9 1 11c0 7.7 11 17 11 17s11-9.3 11-17C23 4.9 18.1 0 12 0zm0 15c-2.2 0-4-1.8-4-4s1.8-4 4-4 4 1.8 4 4-1.8 4-4 4z" />
                                                        </svg>
                                                        <div class="step-node-5 w-7 h-7 rounded-full bg-[#fde08d] border-[3px] border-white shadow flex items-center justify-center">
                                                            <span class="w-2.5 h-2.5 rounded-full bg-[#f59e0b]"></span>
                                                        </div>
                                                        <span class="mt-2 text-[11px] font-bold text-[#143a52]">Prestasi</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-12 gap-4">
                                                <div class="col-span-7 rounded-2xl bg-white p-4 shadow-[0_10px_25px_rgba(15,41,60,0.08)] border border-[#e6f0f6]">
                                                    <h3 class="text-[13px] font-extrabold text-[#0f293c] mb-3">Prestasi</h3>
                                                    <div class="flex items-end justify-around pt-1 pb-1">
                                                        <div class="anim-float-slow" style="animation-delay: 0s;">
                                                            <svg class="w-16 h-16 drop-shadow-sm" viewBox="0 0 64 64" fill="none">
                                                                <path d="M12 12 L14 16 L18 17 L14 19 L12 23 L10 19 L6 17 L10 16 Z" fill="#f7b747" class="anim-twinkle" />
                                                                <path d="M52 8 L53.5 11 L57 12 L53.5 13.5 L52 17 L50.5 13.5 L47 12 L50.5 11 Z" fill="#f7b747" class="anim-twinkle" style="animation-delay: 0.7s;" />
                                                                <path d="M19 20 C11 20, 11 33, 21 34" stroke="#e59a24" stroke-width="3.5" stroke-linecap="round" />
                                                                <path d="M45 20 C53 20, 53 33, 43 34" stroke="#e59a24" stroke-width="3.5" stroke-linecap="round" />
                                                                <path d="M19 16 H45 V29 C45 37 39 43 32 43 C25 43 19 37 19 29 V16 Z" fill="#f7b747" />
                                                                <path d="M23 16 H32 V42 C26 41 23 36 23 29 V16 Z" fill="#ffd26f" opacity="0.7" />
                                                                <rect x="29" y="42" width="6" height="8" fill="#e59a24" />
                                                                <path d="M22 50 H42 L45 56 H19 L22 50 Z" fill="#1d4f72" />
                                                                <rect x="24" y="52" width="16" height="2" rx="1" fill="#89c9e2" />
                                                            </svg>
                                                        </div>
                                                        <div class="anim-float-slow" style="animation-delay: 0.6s;">
                                                            <svg class="w-14 h-16 drop-shadow-sm" viewBox="0 0 56 64" fill="none">
                                                                <path d="M14 10 L26 32 L18 32 L8 10 Z" fill="#5da7c9" />
                                                                <path d="M42 10 L30 32 L38 32 L48 10 Z" fill="#3a85a8" />
                                                                <circle cx="28" cy="42" r="14" fill="#f59e0b" />
                                                                <circle cx="28" cy="42" r="10.5" fill="#ffd26f" />
                                                                <path d="M28 35 L30.2 39.6 L35.2 40.3 L31.6 43.8 L32.5 48.8 L28 46.4 L23.5 48.8 L24.4 43.8 L20.8 40.3 L25.8 39.6 Z" fill="#e08814" />
                                                            </svg>
                                                        </div>
                                                        <div class="anim-float-slow" style="animation-delay: 1.2s;">
                                                            <svg class="w-16 h-16 drop-shadow-sm" viewBox="0 0 64 64" fill="none">
                                                                <rect x="6" y="14" width="52" height="36" rx="5" fill="#f7b747" />
                                                                <rect x="10" y="18" width="44" height="28" rx="3" fill="#ffffff" />
                                                                <rect x="15" y="24" width="22" height="3" rx="1.5" fill="#89c9e2" />
                                                                <rect x="15" y="30" width="30" height="2.5" rx="1.25" fill="#cfe3ee" />
                                                                <rect x="15" y="36" width="20" height="2.5" rx="1.25" fill="#cfe3ee" />
                                                                <path d="M42 46 L40 56 L45 53 L50 56 L48 46 Z" fill="#1d5377" />
                                                                <circle cx="45" cy="43" r="6" fill="#f59e0b" />
                                                                <circle cx="45" cy="43" r="3.5" fill="#ffd26f" />
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-span-5 rounded-2xl bg-[#eaf4f9] p-3.5 border border-[#d6e8f2]">
                                                    <h3 class="text-[12.5px] font-extrabold text-[#0f293c] mb-2.5">Aktivitas &amp; Statistik</h3>
                                                    <div class="grid grid-cols-2 gap-2 items-center">
                                                        <div class="flex flex-col items-center gap-2">
                                                            <svg class="w-11 h-11 anim-donut" viewBox="0 0 42 42">
                                                                <circle cx="21" cy="21" r="14" fill="none" stroke="#cfe3ee" stroke-width="6" />
                                                                <circle cx="21" cy="21" r="14" fill="none" stroke="#1e577a" stroke-width="6" stroke-dasharray="48 88" stroke-dashoffset="0" />
                                                                <circle cx="21" cy="21" r="14" fill="none" stroke="#f7b747" stroke-width="6" stroke-dasharray="24 88" stroke-dashoffset="-48" />
                                                                <circle cx="21" cy="21" r="14" fill="none" stroke="#5fb3d1" stroke-width="6" stroke-dasharray="16 88" stroke-dashoffset="-72" />
                                                            </svg>
                                                            <svg class="w-11 h-11 anim-donut" style="animation-delay: 1.5s;" viewBox="0 0 42 42">
                                                                <circle cx="21" cy="21" r="14" fill="none" stroke="#cfe3ee" stroke-width="6" />
                                                                <circle cx="21" cy="21" r="14" fill="none" stroke="#f59e0b" stroke-width="6" stroke-dasharray="32 88" stroke-dashoffset="0" />
                                                                <circle cx="21" cy="21" r="14" fill="none" stroke="#1e577a" stroke-width="6" stroke-dasharray="36 88" stroke-dashoffset="-32" />
                                                                <circle cx="21" cy="21" r="14" fill="none" stroke="#7dc4de" stroke-width="6" stroke-dasharray="20 88" stroke-dashoffset="-68" />
                                                            </svg>
                                                        </div>
                                                        <div class="flex flex-col justify-between h-full">
                                                            <div class="space-y-1.5 mb-2">
                                                                <div class="flex items-center gap-1.5">
                                                                    <span class="w-2 h-2 rounded-full bg-[#f7b747]"></span>
                                                                    <span class="h-1.5 w-14 rounded-full bg-[#8ec4da]"></span>
                                                                </div>
                                                                <div class="flex items-center gap-1.5">
                                                                    <span class="w-2 h-2 rounded-full bg-[#1e577a]"></span>
                                                                    <span class="h-1.5 w-10 rounded-full bg-[#b5d7e6]"></span>
                                                                </div>
                                                                <div class="flex items-center gap-1.5">
                                                                    <span class="w-2 h-2 rounded-full bg-[#5fb3d1]"></span>
                                                                    <span class="h-1.5 w-12 rounded-full bg-[#8ec4da]"></span>
                                                                </div>
                                                            </div>
                                                            <div class="flex items-end justify-between h-12 px-1 pt-1 border-b border-[#b9d7e6]">
                                                                <div class="bar-item w-2.5 h-6 rounded-t bg-[#f7b747]" style="animation-delay: 0s;"></div>
                                                                <div class="bar-item w-2.5 h-8 rounded-t bg-[#1e577a]" style="animation-delay: 0.3s;"></div>
                                                                <div class="bar-item w-2.5 h-7 rounded-t bg-[#f59e0b]" style="animation-delay: 0.6s;"></div>
                                                                <div class="bar-item w-2.5 h-11 rounded-t bg-[#1e577a]" style="animation-delay: 0.9s;"></div>
                                                                <div class="bar-item w-2.5 h-9 rounded-t bg-[#f7b747]" style="animation-delay: 1.2s;"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 3. RIGHT SIDE: SMARTPHONE MOCKUP -->
                            <div class="parallax-layer absolute right-[105px] top-[200px] z-20" data-parallax="26">
                                <div class="anim-float-delayed">
                                    <div class="hero-pop-phone cursor-pointer hover:-translate-y-2.5 hover:scale-105 relative w-[216px] rounded-[28px] bg-[#0f293c] p-2.5 rotate-6 phone-glow border border-[#4ca6c8]/40">
                                        <div class="rounded-[20px] bg-[#f4f9fc] overflow-hidden">
                                            <div class="bg-[#1b4b6b] px-4 py-2.5 flex items-center justify-between text-white/90">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h12" />
                                                </svg>
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <circle cx="18" cy="5" r="2.5" /><circle cx="6" cy="12" r="2.5" /><circle cx="18" cy="19" r="2.5" />
                                                    <path d="M8.5 10.7l7-4.4M8.5 13.3l7 4.4" />
                                                </svg>
                                            </div>
                                            <div class="px-3.5 pt-3 pb-2 bg-[#e8f3f9] flex items-center gap-2.5">
                                                <div class="w-12 h-12 rounded-full bg-[#cfe6f2] border-2 border-white shadow-sm overflow-hidden shrink-0 flex items-end justify-center">
                                                    <svg class="w-11 h-11" viewBox="0 0 48 48" fill="none">
                                                        <path d="M13 24 C13 14, 35 14, 35 24 L37 36 H11 L13 24 Z" fill="#1b3142" />
                                                        <circle cx="24" cy="22" r="7.5" fill="#f5c9a6" />
                                                        <circle cx="21.5" cy="21" r="1" fill="#1b3142" />
                                                        <circle cx="26.5" cy="21" r="1" fill="#1b3142" />
                                                        <path d="M22 25 Q24 27 26 25" stroke="#1b3142" stroke-width="1.2" stroke-linecap="round" />
                                                        <path d="M12 46 C12 36, 36 36, 36 46 Z" fill="#2c6e91" />
                                                    </svg>
                                                </div>
                                                <div class="flex flex-col items-start min-w-0">
                                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[#f7c45f] text-[#0f293c] text-[8.5px] font-bold shadow-sm whitespace-nowrap">
                                                        <span>&#10003;</span> Verified by Lecturer
                                                    </span>
                                                    <span class="mt-1 text-[10px] font-bold text-[#2b5876] tracking-wide">NIM 2204819</span>
                                                </div>
                                            </div>
                                            <div class="px-3 py-3 min-h-[118px] flex justify-end items-center">
                                                <div class="w-[82px] rounded-xl bg-white p-2 shadow-sm border border-[#dfedf5] space-y-2">
                                                    <div class="flex items-center gap-1.5">
                                                        <span class="w-3.5 h-3.5 rounded bg-[#2d6d94] text-white text-[8px] flex items-center justify-center font-bold">&#10003;</span>
                                                        <span class="h-1.5 flex-1 rounded-full bg-[#b5d6e6]"></span>
                                                    </div>
                                                    <div class="flex items-center gap-1.5">
                                                        <span class="w-3.5 h-3.5 rounded bg-[#2d6d94] text-white text-[8px] flex items-center justify-center font-bold">&#10003;</span>
                                                        <span class="h-1.5 flex-1 rounded-full bg-[#b5d6e6]"></span>
                                                    </div>
                                                    <div class="flex items-center gap-1.5">
                                                        <span class="w-3.5 h-3.5 rounded bg-[#2d6d94] text-white text-[8px] flex items-center justify-center font-bold">&#10003;</span>
                                                        <span class="h-1.5 flex-1 rounded-full bg-[#b5d6e6]"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="px-3 pb-3.5 pt-1 flex flex-wrap gap-1.5">
                                                <span class="px-2 py-0.5 rounded-md bg-[#e2eff6] text-[#153f59] text-[8.5px] font-bold">TypeScript</span>
                                                <span class="px-2 py-0.5 rounded-md bg-[#e2eff6] text-[#153f59] text-[8.5px] font-bold">React &amp; Next.js</span>
                                                <span class="px-2 py-0.5 rounded-md bg-[#e2eff6] text-[#153f59] text-[8.5px] font-bold">Machine Learning</span>
                                                <span class="px-2 py-0.5 rounded-md bg-[#e2eff6] text-[#153f59] text-[8.5px] font-bold">UI/UX</span>
                                            </div>
                                        </div>
                                        <div class="anim-float-slow hero-pop-float cursor-pointer hover:-translate-x-2 hover:scale-105 absolute -left-8 top-[106px] w-[148px] rounded-xl bg-white px-2.5 py-2 shadow-[0_12px_24px_rgba(10,30,45,0.28)] border border-[#e3eff5] flex items-center gap-2">
                                            <div class="w-7 h-7 rounded-lg bg-[#fff4db] flex items-center justify-center shrink-0">
                                                <svg class="w-4 h-4 text-[#f59e0b]" viewBox="0 0 24 24" fill="currentColor">
                                                    <path d="M5 4h14v4c0 3.5-2.5 6.3-5.8 6.9V18h3.8v2H7v-2h3.8v-3.1C7.5 14.3 5 11.5 5 8V4z" />
                                                </svg>
                                            </div>
                                            <span class="text-[10px] font-extrabold text-[#0f293c] leading-tight">Finalis<br />Gemastik XVI</span>
                                        </div>
                                        <div class="anim-float-slow hero-pop-float cursor-pointer hover:-translate-x-2 hover:scale-105 absolute -left-8 top-[162px] w-[150px] rounded-xl bg-white px-2.5 py-2 shadow-[0_12px_24px_rgba(10,30,45,0.28)] border border-[#e3eff5] flex items-center gap-2" style="animation-delay: 0.9s;">
                                            <div class="w-7 h-7 rounded-lg bg-[#e8f4fa] flex items-center justify-center shrink-0">
                                                <svg class="w-4 h-4 text-[#256388]" viewBox="0 0 24 24" fill="currentColor">
                                                    <circle cx="9" cy="8" r="3" /><circle cx="16" cy="9" r="2.5" />
                                                    <path d="M3 19c0-3 2.7-5 6-5s6 2 6 5H3zm11 0c0-2 1.5-3.5 3.8-3.5S21 17 21 19h-7z" />
                                                </svg>
                                            </div>
                                            <span class="text-[10px] font-extrabold text-[#0f293c] leading-tight">Ketua Divisi<br />Ristek BEM</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 4. FLOATING SPEECH BUBBLES -->
                            <div class="parallax-layer absolute left-[292px] top-[98px] z-20" data-parallax="32">
                                <div class="anim-float-slow" style="animation-delay: 0.5s;">
                                    <div class="hero-pop-float cursor-pointer hover:-translate-y-2 hover:scale-110 relative w-[96px] h-[44px] rounded-xl bg-white shadow-lg px-2.5 flex items-center gap-2 -rotate-6">
                                        <div class="w-6 h-6 rounded-full bg-[#8ec4da] flex items-center justify-center shrink-0">
                                            <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                <circle cx="12" cy="8" r="4" /><path d="M5 20c0-3.5 3-5.5 7-5.5s7 2 7 5.5" />
                                            </svg>
                                        </div>
                                        <div class="flex-1 space-y-1">
                                            <div class="h-1.5 w-full rounded-full bg-[#cfe3ee]"></div>
                                            <div class="h-1.5 w-2/3 rounded-full bg-[#e3eff5]"></div>
                                        </div>
                                        <div class="absolute -bottom-1.5 right-3 w-3 h-3 bg-white rotate-45"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="parallax-layer absolute left-[882px] top-[156px] z-30" data-parallax="34">
                                <div class="anim-float-delayed" style="animation-delay: 1s;">
                                    <div class="hero-pop-float cursor-pointer hover:-translate-y-2 hover:scale-110 relative w-[114px] h-[46px] rounded-xl bg-white shadow-xl px-2.5 flex items-center gap-2 -rotate-3">
                                        <div class="w-6 h-6 rounded-full bg-[#f7b747] flex items-center justify-center shrink-0">
                                            <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                <circle cx="12" cy="8" r="4" /><path d="M5 20c0-3.5 3-5.5 7-5.5s7 2 7 5.5" />
                                            </svg>
                                        </div>
                                        <div class="flex-1 space-y-1.5">
                                            <div class="h-1.5 w-full rounded-full bg-[#f7b747]/70"></div>
                                            <div class="h-1.5 w-3/4 rounded-full bg-[#cfe3ee]"></div>
                                        </div>
                                        <div class="absolute -bottom-1.5 left-3 w-3 h-3 bg-white rotate-45"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- 5. BOTTOM CENTER: 3 SMALL FLOATING PREVIEW CARDS -->
                            <div class="parallax-layer absolute left-[525px] bottom-[34px] z-20 flex items-end gap-5" data-parallax="22">
                                <div class="anim-float-slow" style="animation-delay: 0.2s;">
                                    <div class="hero-pop-float cursor-pointer hover:-translate-y-3 hover:scale-110 w-[122px] h-[94px] rounded-xl bg-white shadow-2xl p-2.5 -rotate-6 border border-[#e3eff5]">
                                        <div class="h-3.5 w-full rounded-md bg-[#88c2d8] mb-2"></div>
                                        <div class="space-y-1.5">
                                            <div class="flex items-center gap-1.5">
                                                <span class="w-3 h-3 rounded-full bg-[#cfe3ee]"></span>
                                                <span class="h-1.5 flex-1 rounded-full bg-[#d8e9f2]"></span>
                                            </div>
                                            <div class="flex items-center gap-1.5">
                                                <span class="w-3 h-3 rounded-full bg-[#cfe3ee]"></span>
                                                <span class="h-1.5 w-12 rounded-full bg-[#d8e9f2]"></span>
                                            </div>
                                            <div class="flex items-center gap-1.5 pt-0.5">
                                                <span class="w-5 h-4 rounded bg-[#f7b747]"></span>
                                                <span class="h-1.5 flex-1 rounded-full bg-[#e3eff5]"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="anim-float-slow" style="animation-delay: 0.9s;">
                                    <div class="hero-pop-float cursor-pointer hover:-translate-y-3 hover:scale-110 w-[116px] h-[112px] rounded-xl bg-white shadow-2xl p-2.5 -rotate-3 border border-[#e3eff5] flex flex-col justify-between">
                                        <div class="flex items-center gap-1.5">
                                            <span class="w-4 h-3.5 rounded-full bg-[#4a85a6]"></span>
                                            <span class="h-2 flex-1 rounded-full bg-[#88c2d8]"></span>
                                        </div>
                                        <div class="h-12 w-full rounded-lg bg-[#eaf4f9] border border-[#d6e8f2]"></div>
                                        <div class="space-y-1">
                                            <div class="h-1.5 w-full rounded-full bg-[#88c2d8]"></div>
                                            <div class="flex items-center gap-1">
                                                <span class="w-2.5 h-2.5 rounded-full bg-[#f7b747]"></span>
                                                <span class="h-1.5 w-14 rounded-full bg-[#d8e9f2]"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="anim-float-slow" style="animation-delay: 1.5s;">
                                    <div class="hero-pop-float cursor-pointer hover:-translate-y-3 hover:scale-110 w-[112px] h-[82px] rounded-xl bg-white shadow-2xl p-2.5 -rotate-6 border border-[#e3eff5]">
                                        <div class="flex items-center gap-1.5 mb-2">
                                            <span class="w-3 h-3 rounded-full bg-[#f7b747]"></span>
                                            <span class="h-3 flex-1 rounded-md bg-[#f7b747]"></span>
                                        </div>
                                        <div class="space-y-1.5">
                                            <div class="flex items-center gap-1.5">
                                                <span class="w-2.5 h-2.5 rounded-full bg-[#f59e0b]"></span>
                                                <span class="h-1.5 flex-1 rounded-full bg-[#d8e9f2]"></span>
                                            </div>
                                            <div class="flex items-center gap-1.5">
                                                <span class="w-2.5 h-2.5 rounded-full bg-[#f59e0b]"></span>
                                                <span class="h-1.5 w-10 rounded-full bg-[#d8e9f2]"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

<script>
        (function () {
            const stage = document.getElementById('stage');
            const sceneWrapper = document.getElementById('scene-wrapper');
            if (!stage || !sceneWrapper) return;
            const parallaxLayers = stage.querySelectorAll('.parallax-layer');

            function scaleScene() {
                const baseWidth = 1280;
                const baseHeight = 680;
                const availableWidth = stage.clientWidth;
                const availableHeight = stage.clientHeight;
                const scale = Math.min(availableWidth / baseWidth, availableHeight / baseHeight);
                sceneWrapper.style.transform = `scale(${scale})`;
            }

            window.addEventListener('resize', scaleScene);
            window.addEventListener('load', scaleScene);
            scaleScene();

            let mouseX = 0;
            let mouseY = 0;
            let currentX = 0;
            let currentY = 0;

            stage.addEventListener('mousemove', (e) => {
                const rect = stage.getBoundingClientRect();
                mouseX = ((e.clientX - rect.left) / rect.width - 0.5) * 2;
                mouseY = ((e.clientY - rect.top) / rect.height - 0.5) * 2;
            });

            stage.addEventListener('mouseleave', () => {
                mouseX = 0;
                mouseY = 0;
            });

            function animateParallax() {
                currentX += (mouseX - currentX) * 0.08;
                currentY += (mouseY - currentY) * 0.08;

                parallaxLayers.forEach((layer) => {
                    const depth = parseFloat(layer.getAttribute('data-parallax')) || 15;
                    const moveX = -currentX * depth;
                    const moveY = -currentY * depth;
                    layer.style.transform = `translate3d(${moveX.toFixed(2)}px, ${moveY.toFixed(2)}px, 0)`;
                });

                requestAnimationFrame(animateParallax);
            }

            animateParallax();
        })();
</script>
