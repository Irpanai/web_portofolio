<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CMS Dashboard</title>
    @vite(['resources/css/cms.css'])
</head>
<body>

<div class="cms-sidebar-backdrop" id="cms-sidebar-backdrop" onclick="toggleCmsSidebar(false)"></div>

<div class="layout">
    
    <!-- LEFT SIDEBAR -->
    <aside class="sidebar" id="cms-sidebar">
        <div class="sidebar-header">
            <div class="d-flex align-center gap-1">
                <div style="width: 8px; height: 8px; border-radius: 2px; background: #10b981; box-shadow: 0 0 10px rgba(16, 185, 129, 0.65);"></div>
                <h2 style="font-size: 14px; letter-spacing: 0.1em; font-weight: 700;">ARCH.01 // CMS</h2>
            </div>
            <div class="mono text-muted text-xs mt-1" style="margin-top: 4px;">PORTFOLIO STATE ENGINE</div>
        </div>
        
        <nav class="sidebar-nav" style="overflow-y: auto;">
            <!-- Main Nav Item -->
            <div class="nav-item active" id="nav-landing-page" style="margin-bottom: 8px;">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line></svg>
                Landing Page
            </div>
            
            <!-- NEW: Sections moved into Sidebar as a submenu -->
            <div style="padding-left: 20px; display: flex; flex-direction: column; gap: 4px; margin-bottom: 18px;">
                <a href="#" class="sidebar-section-link text-sm text-sec active" data-target="sec-hero">01 // Hero & Bio</a>
                <a href="#" class="sidebar-section-link text-sm text-sec" data-target="sec-stats">02 // Stats & Matrix</a>
                <a href="#" class="sidebar-section-link text-sm text-sec" data-target="sec-skills">03 // Skills & Pillars</a>
                <a href="#" class="sidebar-section-link text-sm text-sec" data-target="sec-portfolio">04 // Portfolio Seq...</a>
                <a href="#" class="sidebar-section-link text-sm text-sec" data-target="sec-experience">05 // Experience</a>
                <a href="#" class="sidebar-section-link text-sm text-sec" data-target="sec-services">06 // Services</a>
                <a href="#" class="sidebar-section-link text-sm text-sec" data-target="sec-contact">07 // Contact</a>
                <a href="#" class="sidebar-section-link text-sm text-sec" data-target="sec-journey">08 // Life Journey</a>
                <a href="#" class="sidebar-section-link text-sm text-sec" data-target="sec-notes">09 // Engineering Notes</a>
                <a href="#" class="sidebar-section-link text-sm text-sec" data-target="sec-testimonials">10 // Testimonials &amp; Acc @if(($analytics['pending_testimonials'] ?? 0) > 0)<span class="badge mono" style="background: #f59e0b; color: #000; font-size: 9px; padding: 1px 5px; margin-left: 4px;">{{ $analytics['pending_testimonials'] }}</span>@endif</a>
                <a href="#" class="sidebar-section-link text-sm text-sec" data-target="sec-credentials">11 // Certificates &amp; Awards</a>
                <a href="#" class="sidebar-section-link text-sm text-sec" data-target="sec-now">12 // Now &amp; Changelog</a>
                <a href="#" class="sidebar-section-link text-sm text-sec" data-target="sec-account">13 // Account Security</a>
                <a href="#" class="sidebar-section-link text-sm text-sec" data-target="sec-tracker">14 // Client Tracker</a>
                <a href="#" class="sidebar-section-link text-sm text-sec" data-target="sec-guestbook">15 // Guestbook Wall</a>
            </div>

            <a href="#" id="nav-inbox" class="nav-item" onclick="event.preventDefault(); document.querySelectorAll('.editor-section').forEach(el => el.style.display = 'none'); document.getElementById('sec-inbox').style.display = 'block'; document.querySelectorAll('.sidebar-section-link').forEach(el => el.classList.remove('active')); document.getElementById('nav-landing-page').classList.remove('active'); document.getElementById('nav-chat-logs')?.classList.remove('active'); this.classList.add('active'); toggleCmsSidebar(false);">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                Inbox / Inquiries
            </a>

            <a href="#" id="nav-chat-logs" class="nav-item" onclick="event.preventDefault(); document.querySelectorAll('.editor-section').forEach(el => el.style.display = 'none'); document.getElementById('sec-chat-logs').style.display = 'block'; document.querySelectorAll('.sidebar-section-link').forEach(el => el.classList.remove('active')); document.getElementById('nav-landing-page').classList.remove('active'); document.getElementById('nav-inbox')?.classList.remove('active'); this.classList.add('active'); toggleCmsSidebar(false);">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                AI Chat Logs
            </a>
        </nav>
        
        <div class="sidebar-footer">
            <div class="mono text-muted text-xs mb-2 d-flex justify-between" style="margin-bottom: 8px;">
                <span>VIEW: LIVE</span>
                <a href="/" target="_blank" style="color: inherit;">PORTFOLIO &nearr;</a>
            </div>
            <div class="user-card">
                <div class="avatar" style="border-color: rgba(16, 185, 129, 0.45); color: #34d399;">IA</div>
                <div style="flex-grow: 1;">
                    <div id="sidebar-admin-name" style="font-size: 11px; font-weight: 500;">{{ auth()->user()?->name ?? 'M. Irfan Akbar' }}</div>
                    <div class="text-xs text-muted">SYS ADMIN</div>
                </div>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" title="Logout" class="btn btn-ghost" style="padding: 4px 8px; font-size: 10px; color: #ef4444;">LOGOUT</button>
                </form>
            </div>
        </div>
    </aside>
    
    <!-- MAIN CONTENT -->
    <main class="main">
        <header class="main-header">
            <div class="d-flex align-center gap-2">
                <button type="button" class="cms-mobile-menu-btn" onclick="toggleCmsSidebar()" aria-label="Menu">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
                </button>
                <span class="mono text-xs text-sec cms-header-meta" style="line-height:1.2;">PORTFOLIO<br>SUITE</span>
                <span class="text-sec cms-header-meta">&rsaquo;</span>
                <h1 style="font-size: 13px; font-weight: 600;">CMS MANAGER</h1>
                
                <div class="d-flex align-center gap-1 cms-header-meta" style="margin-left: 24px; border-left: 1px solid var(--border); padding-left: 24px;">
                    <div style="width:6px; height:6px; border-radius:50%; background:#10b981;" id="save-status-indicator"></div>
                    <span class="mono text-xs" id="save-status-text">LIVE ROUTER</span>
                </div>
            </div>
            
            <div class="d-flex align-center gap-2">
                <!-- Lang Toggle -->
                <div class="d-flex align-center gap-1 cursor-pointer" onclick="toggleCmsLang()" style="border: 1px solid var(--border); border-radius: 20px; padding: 2px;">
                    <span id="cms-lang-en" style="padding: 4px 8px; border-radius: 12px; font-size: 10px; font-weight: bold; background: white; color: black;" class="mono">EN</span>
                    <span id="cms-lang-id" style="padding: 4px 8px; border-radius: 12px; font-size: 10px; color: var(--text-sec);" class="mono">ID</span>
                </div>
                
                <!-- Theme Toggle -->
                <button class="btn btn-ghost" onclick="toggleCmsTheme()" id="cms-theme-btn" style="padding: 6px; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.2 4.2l1.4 1.4M18.4 18.4l1.4 1.4M1 12h2M21 12h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4"/></svg>
                </button>

                <button class="btn btn-ghost cms-discard-btn" onclick="window.location.reload()">Discard Changes</button>
                <button class="btn btn-white" id="btn-save">Save & Publish</button>
            </div>
        </header>
        
        <div class="editor">
            <div class="editor-inner">

                <!-- ANALYTICS HUD -->
                <div class="card" style="margin-bottom: 20px; border-color: rgba(16, 185, 129, 0.25);">
                    <div class="card-header">
                        <div class="d-flex align-center">
                            <span class="badge mono text-xs" style="background: rgba(16,185,129,0.16); color: #34d399; border: 1px solid rgba(16,185,129,0.35);">TELEMETRY</span>
                            <h2 style="font-size: 13px; font-weight: 600;">Portfolio Analytics &amp; Engagement</h2>
                        </div>
                        <span class="mono text-xs text-muted">LIVE COUNTERS</span>
                    </div>
                    <div class="card-body">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 12px;">
                            <div style="background: var(--bg-input); border: 1px solid var(--border); border-radius: 10px; padding: 14px;">
                                <div class="mono text-xs text-muted" style="font-size: 10px; margin-bottom: 4px;">HOME VIEWS</div>
                                <div style="font-size: 22px; font-weight: 700; color: #fff;">{{ number_format($analytics['home_views'] ?? 0) }}</div>
                            </div>
                            <div style="background: var(--bg-input); border: 1px solid var(--border); border-radius: 10px; padding: 14px;">
                                <div class="mono text-xs text-muted" style="font-size: 10px; margin-bottom: 4px;">JOURNEY VIEWS</div>
                                <div style="font-size: 22px; font-weight: 700; color: #fff;">{{ number_format($analytics['journey_views'] ?? 0) }}</div>
                            </div>
                            <div style="background: var(--bg-input); border: 1px solid var(--border); border-radius: 10px; padding: 14px;">
                                <div class="mono text-xs text-muted" style="font-size: 10px; margin-bottom: 4px;">CASE STUDY VIEWS</div>
                                <div style="font-size: 22px; font-weight: 700; color: #fff;">{{ number_format($analytics['project_views'] ?? 0) }}</div>
                            </div>
                            <div style="background: var(--bg-input); border: 1px solid var(--border); border-radius: 10px; padding: 14px;">
                                <div class="mono text-xs text-muted" style="font-size: 10px; margin-bottom: 4px;">AI BOT CHATS</div>
                                <div style="font-size: 22px; font-weight: 700; color: #34d399;">{{ number_format($analytics['ai_chats'] ?? 0) }}</div>
                            </div>
                            <div style="background: var(--bg-input); border: 1px solid var(--border); border-radius: 10px; padding: 14px;">
                                <div class="mono text-xs text-muted" style="font-size: 10px; margin-bottom: 4px;">INBOX INQUIRIES</div>
                                <div style="font-size: 22px; font-weight: 700; color: #fff;">{{ $analytics['total_inquiries'] ?? 0 }} <span class="mono" style="font-size: 11px; color: #34d399;">({{ $analytics['unread_inquiries'] ?? 0 }} new)</span></div>
                            </div>
                            <div style="background: var(--bg-input); border: 1px solid var(--border); border-radius: 10px; padding: 14px;">
                                <div class="mono text-xs text-muted" style="font-size: 10px; margin-bottom: 4px;">REACTIONS ⚡</div>
                                <div style="font-size: 22px; font-weight: 700; color: #34d399;">{{ number_format($analytics['reactions_total'] ?? 0) }}</div>
                            </div>
                        </div>
                        <div style="margin-top: 14px; padding-top: 14px; border-top: 1px solid var(--border); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px;">
                            <span class="mono text-xs text-muted">1-CLICK CMS BACKUP &amp; TELEMETRY</span>
                            <div class="d-flex gap-2" style="flex-wrap: wrap;">
                                <a href="{{ route('dashboard.export') }}" class="btn btn-outline mono text-xs" style="padding: 6px 12px; text-decoration: none;">EXPORT JSON &darr;</a>
                                <label class="btn btn-outline mono text-xs" style="padding: 6px 12px; cursor: pointer; margin: 0;">
                                    IMPORT JSON &uarr;
                                    <input type="file" accept=".json,application/json" style="display: none;" onchange="importCmsBackup(event)">
                                </label>
                                <button type="button" onclick="resetAnalyticsCounters()" class="btn btn-outline mono text-xs" style="padding: 6px 12px; border-color: #f59e0b; color: #f59e0b;">RESET COUNTERS</button>
                                <button type="button" onclick="clearPortfolioCache()" class="btn btn-outline mono text-xs" style="padding: 6px 12px; border-color: #34d399; color: #34d399;">CLEAR CACHE</button>
                                <span id="backup-status" class="mono text-xs" style="color: #34d399; align-self: center;"></span>
                            </div>
                        </div>
                        <div style="margin-top: 12px; padding-top: 12px; border-top: 1px solid var(--border); display: flex; flex-wrap: wrap; align-items: center; gap: 8px;">
                            <span class="mono text-xs text-muted" style="font-size: 10px;">QUICK PAGES:</span>
                            <a href="{{ route('notes.index') }}" target="_blank" class="btn btn-outline mono text-xs" style="padding: 3px 8px; text-decoration: none;">/notes &nearr;</a>
                            <a href="{{ route('certificates.index') }}" target="_blank" class="btn btn-outline mono text-xs" style="padding: 3px 8px; text-decoration: none;">/certificates &nearr;</a>
                            <a href="{{ route('book.show') }}" target="_blank" class="btn btn-outline mono text-xs" style="padding: 3px 8px; text-decoration: none;">/book &nearr;</a>
                            <a href="{{ route('card.show') }}" target="_blank" class="btn btn-outline mono text-xs" style="padding: 3px 8px; text-decoration: none;">/card &nearr;</a>
                            <a href="{{ route('resume.show') }}" target="_blank" class="btn btn-outline mono text-xs" style="padding: 3px 8px; text-decoration: none;">/resume &nearr;</a>
                            <a href="{{ route('now.show') }}" target="_blank" class="btn btn-outline mono text-xs" style="padding: 3px 8px; text-decoration: none;">/now &nearr;</a>
                        </div>
                        @if(!empty($auditLogs))
                        <div style="margin-top: 14px; padding-top: 12px; border-top: 1px solid var(--border);">
                            <div class="mono text-xs text-muted" style="font-size: 10px; margin-bottom: 8px;">RECENT CMS AUDIT LOG</div>
                            <div style="display: flex; flex-direction: column; gap: 4px; max-height: 110px; overflow-y: auto;">
                                @foreach(array_slice($auditLogs, 0, 5) as $audit)
                                <div class="mono text-xs" style="display: flex; justify-content: space-between; gap: 10px; color: #a1a1aa; font-size: 11px;">
                                    <span>• {{ $audit['action'] ?? '' }} <span style="color: #71717a;">({{ $audit['actor'] ?? 'admin' }})</span></span>
                                    <span style="color: #71717a; white-space: nowrap;">{{ $audit['timestamp'] ?? '' }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- SEC 1 -->
                <div class="card editor-section" id="sec-hero">
                    <div class="card-header">
                        <div class="d-flex align-center">
                            <span class="badge mono text-xs">SEC 1</span>
                            <h2 style="font-size: 13px; font-weight: 600;">Hero & Primary Identity</h2>
                        </div>
                        <span class="mono text-xs text-muted">HERO HEADER BINDING: MOUNTED</span>
                    </div>
                    
                    <div class="card-body">
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">FULL NAME <span class="text-muted">*REQUIRED</span></label>
                                <input type="text" class="form-input" id="input-hero-name" value="{{ $data['hero_name'] ?? '' }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">PRIMARY ROLE / TITLE <span class="text-muted">*REQUIRED</span></label>
                                <input type="text" class="form-input" id="input-hero-role" value="{{ $data['hero_role'] ?? '' }}">
                            </div>
                        </div>
                        
                        <div class="toggle-box" style="cursor: pointer; display: flex; justify-content: space-between; align-items: center;" onclick="toggleAvailability()">
                            <div>
                                <div style="font-size: 12px; font-weight: 600;">AVAILABILITY STATUS BADGE</div>
                                <div class="text-muted text-xs" style="margin-top: 4px;">CURRENT SETTING: <span id="availability-text">{{ ($data['hero_availability_status'] ?? '1') == '1' ? 'AVAILABLE FOR FREELANCE & FULL TIME' : 'UNAVAILABLE AT THE MOMENT' }}</span></div>
                            </div>
                            <input type="hidden" id="input-hero-availability-status" value="{{ $data['hero_availability_status'] ?? '1' }}">
                            <div id="availability-toggle-ui" style="width: 44px; height: 24px; border-radius: 12px; background: {{ ($data['hero_availability_status'] ?? '1') == '1' ? 'white' : '#333' }}; position: relative; transition: background 0.3s; flex-shrink: 0;">
                                <div id="availability-toggle-circle" style="width: 20px; height: 20px; border-radius: 50%; background: {{ ($data['hero_availability_status'] ?? '1') == '1' ? 'black' : '#888' }}; position: absolute; top: 2px; left: {{ ($data['hero_availability_status'] ?? '1') == '1' ? '22px' : '2px' }}; transition: left 0.3s, background 0.3s;"></div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <span>COPY / BIO SUB-HEADLINE</span>
                                <span>EN</span>
                            </label>
                            <textarea class="form-input" id="input-hero-bio-en">{{ $data['hero_bio_en'] ?? '' }}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">
                                <span>COPY / BIO SUB-HEADLINE</span>
                                <span>ID</span>
                            </label>
                            <textarea class="form-input" id="input-hero-bio-id">{{ $data['hero_bio_id'] ?? '' }}</textarea>
                        </div>
                        
                        <div class="upload-box">
                            <input type="hidden" id="input-hero-image" value="{{ $data['hero_image'] ?? 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=150' }}">
                            <input type="file" id="hero-image-file" style="display:none;" accept="image/*" onchange="uploadHeroImage(event)">
                            <img src="{{ $data['hero_image'] ?? 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=150' }}" alt="Portrait" class="upload-thumb" id="hero-image-thumb" style="object-fit: cover; object-position: center {{ $data['hero_image_align'] ?? '50' }}%;">
                            <div style="flex-grow: 1;">
                                <div class="d-flex justify-between" style="margin-bottom: 4px;">
                                    <h3 style="font-size: 12px; font-weight: 600;">Hero Portrait Asset</h3>
                                    <span class="mono text-xs text-muted" id="hero-image-status">{{ str_starts_with($data['hero_image'] ?? '', 'data:') ? 'BASE64 SYNCED' : 'IMAGE LOADED' }}</span>
                                </div>
                                <p class="text-muted text-xs" style="margin-bottom: 12px;">Optimal dimension: 1600x1200px. High contrast recommended. Center focal point.</p>
                                <div class="d-flex gap-1" style="margin-bottom: 12px;">
                                    <button type="button" class="btn btn-outline mono text-xs" onclick="document.getElementById('hero-image-file').click()">REPLACE MEDIA</button>
                                    <button type="button" class="btn btn-ghost mono text-xs" onclick="removeHeroImage()">REMOVE ASSET</button>
                                </div>
                                <div class="form-group" style="margin-bottom: 8px;">
                                    <label class="form-label" style="font-size: 10px;">ATAU PASTE URL GAMBAR LANGSUNG (HTTPS)</label>
                                    <input type="text" id="input-hero-image-url" class="form-input" style="font-size: 11px; padding: 6px 10px;" placeholder="https://example.com/foto.jpg" value="{{ str_starts_with($data['hero_image'] ?? '', 'http') ? ($data['hero_image'] ?? '') : '' }}" oninput="if(this.value.trim()){ document.getElementById('input-hero-image').value = this.value.trim(); document.getElementById('hero-image-thumb').src = this.value.trim(); document.getElementById('hero-image-status').innerText = 'URL LINKED'; }">
                                </div>
                                <div class="form-group" style="margin-bottom: 0;">
                                    <div class="d-flex justify-between" style="margin-bottom: 4px;">
                                        <label class="form-label" style="font-size: 10px;">ADJUST FOCUS (UP / DOWN)</label>
                                        <span class="mono text-xs text-muted" id="align-val-display">{{ $data['hero_image_align'] ?? '50' }}%</span>
                                    </div>
                                    <input type="range" id="input-hero-image-align" class="form-input" min="0" max="100" value="{{ $data['hero_image_align'] ?? '50' }}" style="padding: 0; height: auto;" oninput="document.getElementById('hero-image-thumb').style.objectPosition = 'center ' + this.value + '%'; document.getElementById('align-val-display').innerText = this.value + '%';">
                                </div>
                            </div>
                        </div>

                        <div class="upload-box" style="margin-top: 16px;">
                            <input type="hidden" id="input-cv-file" value="{{ $data['cv_file'] ?? '/storage/cv/cv-muhammad-irfan-akbar.pdf' }}">
                            <input type="file" id="cv-upload-file" style="display:none;" accept="application/pdf" onchange="uploadCvDocument(event)">
                            <div style="width: 48px; height: 48px; display: flex; align-items: center; justify-content: center; background: #222; border: 1px solid #333; border-radius: 4px; flex-shrink: 0;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #ef4444;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            </div>
                            <div style="flex-grow: 1;">
                                <div class="d-flex justify-between" style="margin-bottom: 4px;">
                                    <h3 style="font-size: 12px; font-weight: 600;">Curriculum Vitae (CV) PDF Asset</h3>
                                    <span class="mono text-xs text-muted" id="cv-status">PDF LINKED</span>
                                </div>
                                <p class="text-muted text-xs" style="margin-bottom: 12px;">Active PDF: <a href="{{ route('cv.view') }}" target="_blank" class="mono" style="color: #10b981; text-decoration: underline;">View Current CV &nearr;</a></p>
                                <div class="d-flex gap-1">
                                    <button type="button" class="btn btn-outline mono text-xs" onclick="document.getElementById('cv-upload-file').click()">REPLACE CV (PDF)</button>
                                    <a href="{{ route('cv.download') }}" class="btn btn-ghost mono text-xs" style="display: inline-flex; align-items: center;">DOWNLOAD CV</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SEC 2 -->
                <div class="card editor-section" id="sec-stats" style="display: none;">
                    <div class="card-header">
                        <div class="d-flex align-center">
                            <span class="badge mono text-xs">SEC 2</span>
                            <h2 style="font-size: 13px; font-weight: 600;">Quick Stats & Metrics HUD</h2>
                        </div>
                        <span class="mono text-xs text-muted">GRID COUNTERS</span>
                    </div>
                    <div class="card-body">
                        <div class="grid-3">
                            @foreach(($data['stats'] ?? []) as $i => $stat)
                            <div class="form-group">
                                <label class="form-label">STAT {{ $i + 1 }}</label>
                                <input type="text" class="form-input" id="input-stat-{{$i}}-val" style="font-size: 18px; font-weight: 700; padding: 16px;" value="{{ $stat['value'] }}">
                                <input type="text" class="form-input text-sm" id="input-stat-{{$i}}-label" value="{{ $stat['label_en'] }}">
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <!-- SEC 3 -->
                <div class="card editor-section" id="sec-skills" style="display: none;">
                    <div class="card-header">
                        <div class="d-flex align-center">
                            <span class="badge mono text-xs">SEC 3</span>
                            <h2 style="font-size: 13px; font-weight: 600;">Skills Matrix & Core Pillars</h2>
                        </div>
                        <button type="button" class="btn btn-outline mono text-xs" style="padding: 4px 8px;" onclick="addSkillRow()">+ ADD NEW</button>
                    </div>
                    <div class="card-body">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 16px;" id="skills-container">
                            @foreach(($data['skills'] ?? []) as $i => $skill)
                            <div class="skill-item group" style="background: #121212; padding: 24px; border: 1px solid #222; border-radius: 12px; transition: all 0.3s ease; display: flex; flex-direction: column;">
                                <div class="d-flex justify-between" style="margin-bottom: 24px;">
                                    <span class="mono text-xs" style="color: #71717a; letter-spacing: 0.1em;">PIL.0{{ $i + 1 }}</span>
                                    <span class="text-xs" style="color: #555; cursor: pointer;" onclick="this.closest('.skill-item').remove()">✖</span>
                                </div>
                                <input type="text" class="form-input s-title" value="{{ $skill['title_en'] }}" placeholder="Skill Title" style="background: transparent; border: none; padding: 0; font-size: 24px; font-weight: 700; color: white; margin-bottom: 16px; box-shadow: none; width: 100%; outline: none;">
                                <input type="hidden" class="s-icon" value="{{ $skill['icon'] ?? '' }}">
                                <textarea class="form-input s-desc" placeholder="Description before points..." style="background: transparent; border: none; padding: 0; font-size: 14px; line-height: 1.625; color: #a1a1aa; resize: vertical; min-height: 60px; box-shadow: none; width: 100%; outline: none; margin-bottom: 16px;">{{ $skill['description_en'] ?? '' }}</textarea>
                                <textarea class="form-input s-items" placeholder="Bullet points (comma separated)" style="background: transparent; border: none; padding: 0; font-size: 14px; line-height: 1.625; color: #d4d4d8; font-weight: 500; resize: vertical; min-height: 80px; box-shadow: none; width: 100%; outline: none; flex-grow: 1;">{{ $skill['items_en'] }}</textarea>
                                <div style="margin-top: 32px; font-family: monospace; font-size: 9px; color: #52525b; letter-spacing: 0.1em;">SPECS: COGNITIVE / SYNC</div>
                            </div>
                            @endforeach
                        </div>

                        <div style="margin-top: 32px; padding-top: 24px; border-top: 1px solid var(--border);">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label mono" style="font-size: 11px; color: #a1a1aa; letter-spacing: 0.1em; display: flex; align-items: center; gap: 8px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="miter"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
                                    CORE TOOLING SUITE (COMMA SEPARATED)
                                </label>
                                <input type="text" class="form-input" id="input-core-tools" value="{{ $data['core_tools'] ?? 'Figma Pro, Adobe Creative Cloud (Ps, Ai, Pr), VS Code Engine, CapCut Pro, Git & CLI' }}" placeholder="e.g. Figma Pro, React.js, VS Code" style="background: #111; border: 1px solid #333; color: white;">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- SEC 4 -->
                <div class="card editor-section" id="sec-portfolio" style="display: none;">
                    <div class="card-header">
                        <div class="d-flex align-center">
                            <span class="badge mono text-xs">SEC 4</span>
                            <h2 style="font-size: 13px; font-weight: 600;">Featured Portfolio Sequencing</h2>
                        </div>
                        <button type="button" class="btn btn-outline mono text-xs" style="padding: 4px 8px;" onclick="addPortfolioRow()">+ ADD NEW</button>
                    </div>
                    <div class="card-body" id="portfolio-container" style="padding: 16px;">
                        @foreach(($data['projects'] ?? []) as $i => $item)
                        <div class="portfolio-item grid-2" style="background: var(--bg-input); padding: 16px; margin-bottom: 16px; border: 1px solid var(--border);">
                            <div class="form-group"><label class="form-label">Title EN</label><input type="text" class="form-input p-title-en" value="{{ $item['title_en'] }}"></div>
                            <div class="form-group"><label class="form-label">Title ID</label><input type="text" class="form-input p-title-id" value="{{ $item['title_id'] ?? '' }}"></div>
                            <div class="form-group"><label class="form-label">Category</label><input type="text" class="form-input p-category" value="{{ $item['category'] ?? '' }}"></div>
                            <div class="form-group"><label class="form-label">Year</label><input type="text" class="form-input p-year" value="{{ $item['year'] ?? '' }}"></div>
                            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Image URL</label><input type="text" class="form-input p-image" value="{{ $item['image'] ?? '' }}"></div>
                            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Description EN</label><textarea class="form-input p-desc-en" rows="2">{{ $item['description_en'] ?? '' }}</textarea></div>
                            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Description ID</label><textarea class="form-input p-desc-id" rows="2">{{ $item['description_id'] ?? '' }}</textarea></div>
                            <div class="form-group"><label class="form-label">Tags (comma separated)</label><input type="text" class="form-input p-tags" value="{{ $item['tags'] ?? '' }}"></div>
                            <div class="form-group"><label class="form-label">Link</label><input type="text" class="form-input p-link" value="{{ $item['link'] ?? '' }}"></div>
                            <div class="form-group" style="grid-column: span 2;">
                                <label class="form-label">Demo Video URL (YouTube / MP4 — Optional)</label>
                                <input type="text" class="form-input p-video" placeholder="https://www.youtube.com/watch?v=... or https://.../demo.mp4" value="{{ $item['demo_video_url'] ?? '' }}">
                            </div>
                            <div class="form-group" style="grid-column: span 2;">
                                <div class="d-flex justify-between align-center" style="margin-bottom: 6px;">
                                    <label class="form-label" style="margin-bottom: 0;">Gallery Screenshot URLs (1 URL per line — Lightbox Zoom)</label>
                                    <label class="btn btn-outline mono text-xs" style="padding: 3px 10px; cursor: pointer; margin: 0; border-color: #34d399; color: #34d399;">
                                        + UPLOAD SCREENSHOT
                                        <input type="file" accept="image/*" style="display: none;" onchange="uploadProjectGalleryImage(event, this)">
                                    </label>
                                </div>
                                <textarea class="form-input p-gallery mono" rows="3" style="font-size: 11px;" placeholder="https://example.com/screen-1.jpg&#10;https://example.com/screen-2.jpg">{{ $item['gallery_images'] ?? '' }}</textarea>
                            </div>
                            <button type="button" class="btn btn-outline text-xs" style="grid-column: span 2; border-color: #ef4444; color: #ef4444;" onclick="this.parentElement.remove()">Remove</button>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- SEC 5 -->
                <div class="card editor-section" id="sec-experience" style="display: none;">
                    <div class="card-header">
                        <div class="d-flex align-center">
                            <span class="badge mono text-xs">SEC 5</span>
                            <h2 style="font-size: 13px; font-weight: 600;">Experience Pipeline</h2>
                        </div>
                        <button type="button" class="btn btn-outline mono text-xs" style="padding: 4px 8px;" onclick="addExperienceRow()">+ ADD NEW</button>
                    </div>
                    <div class="card-body" id="experience-container">
                        @foreach(($data['experiences'] ?? []) as $i => $item)
                        <div class="experience-item grid-2" style="background: var(--bg-input); padding: 16px; margin-bottom: 16px; border: 1px solid var(--border);">
                            <div class="form-group"><label class="form-label">Role EN</label><input type="text" class="form-input e-role-en" value="{{ $item['role_en'] }}"></div>
                            <div class="form-group"><label class="form-label">Role ID</label><input type="text" class="form-input e-role-id" value="{{ $item['role_id'] ?? '' }}"></div>
                            <div class="form-group"><label class="form-label">Company</label><input type="text" class="form-input e-company" value="{{ $item['company'] ?? '' }}"></div>
                            <div class="form-group"><label class="form-label">Duration</label><input type="text" class="form-input e-duration" value="{{ $item['duration'] ?? '' }}"></div>
                            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Description EN</label><textarea class="form-input e-desc-en" rows="2">{{ $item['description_en'] ?? '' }}</textarea></div>
                            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Description ID</label><textarea class="form-input e-desc-id" rows="2">{{ $item['description_id'] ?? '' }}</textarea></div>
                            <button type="button" class="btn btn-outline text-xs" style="grid-column: span 2; border-color: #ef4444; color: #ef4444;" onclick="this.parentElement.remove()">Remove</button>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- SEC 6 -->
                <div class="card editor-section" id="sec-services" style="display: none;">
                    <div class="card-header">
                        <div class="d-flex align-center">
                            <span class="badge mono text-xs">SEC 6</span>
                            <h2 style="font-size: 13px; font-weight: 600;">Services Catalog</h2>
                        </div>
                        <button type="button" class="btn btn-outline mono text-xs" style="padding: 4px 8px;" onclick="addServiceRow()">+ ADD NEW</button>
                    </div>
                    <div class="card-body" id="services-container">
                        @foreach(($data['services'] ?? []) as $i => $item)
                        <div class="service-item grid-2" style="background: var(--bg-input); padding: 16px; margin-bottom: 16px; border: 1px solid var(--border);">
                            <div class="form-group"><label class="form-label">Title EN</label><input type="text" class="form-input s-title-en" value="{{ $item['title_en'] }}"></div>
                            <div class="form-group"><label class="form-label">Title ID</label><input type="text" class="form-input s-title-id" value="{{ $item['title_id'] ?? '' }}"></div>
                            <div class="form-group"><label class="form-label">Authority</label><input type="text" class="form-input s-authority" value="{{ $item['authority'] ?? '' }}"></div>
                            <div class="form-group"><label class="form-label">Year</label><input type="text" class="form-input s-year" value="{{ $item['year'] ?? '' }}"></div>
                            <div class="form-group"><label class="form-label">Status</label><input type="text" class="form-input s-status" value="{{ $item['status'] ?? '' }}"></div>
                            <div class="form-group"><label class="form-label">Tag (e.g. CERTIFIED)</label><input type="text" class="form-input s-tag" value="{{ $item['tag'] ?? '' }}"></div>
                            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Description EN</label><textarea class="form-input s-desc-en" rows="2">{{ $item['description_en'] ?? '' }}</textarea></div>
                            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Description ID</label><textarea class="form-input s-desc-id" rows="2">{{ $item['description_id'] ?? '' }}</textarea></div>
                            <button type="button" class="btn btn-outline text-xs" style="grid-column: span 2; border-color: #ef4444; color: #ef4444;" onclick="this.parentElement.remove()">Remove</button>
                        </div>
                        @endforeach
                    </div>

                    <div style="margin-top: 32px; padding-top: 24px; border-top: 1px solid var(--border);">
                        <div style="background: #121212; border: 1px solid #222; border-radius: 12px; padding: 24px;">
                            <div class="d-flex align-center gap-2 mb-4" style="margin-bottom: 20px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-muted"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><rect x="7" y="7" width="3" height="3"></rect><rect x="14" y="7" width="3" height="3"></rect><rect x="7" y="14" width="3" height="3"></rect><rect x="14" y="14" width="3" height="3"></rect></svg>
                                <h3 style="font-size: 12px; font-weight: 700; letter-spacing: 0.1em; color: white; font-family: monospace; margin: 0;">CREDENTIAL REPOSITORY FOOTER CARD</h3>
                            </div>
                            <div class="grid-2">
                                <div class="form-group">
                                    <label class="form-label">CARD TITLE</label>
                                    <input type="text" class="form-input" id="input-evolution-title" value="{{ $data['evolution_title_en'] ?? 'Continuous Evolution' }}" style="background: #1a1a1a;">
                                </div>
                                <div class="form-group" style="grid-column: span 2;">
                                    <label class="form-label">CARD DESCRIPTION</label>
                                    <textarea class="form-input" id="input-evolution-desc" rows="2" style="background: #1a1a1a;">{{ $data['evolution_desc_en'] ?? 'Regularly updating modern stacks across React, Next.js, Headless CMS, and architectural UI design systems.' }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SEC 7 -->
                <div class="card editor-section" id="sec-contact" style="display: none;">
                    <div class="card-header">
                        <div class="d-flex align-center">
                            <span class="badge mono text-xs">SEC 7</span>
                            <h2 style="font-size: 13px; font-weight: 600;">Contact Routing</h2>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">INBOUND ROUTING EMAIL ADDRESS (GMAIL)</label>
                                <input type="email" class="form-input" id="input-contact" value="{{ $data['contact_email'] ?? '' }}" placeholder="muhammad.irfnak@gmail.com">
                            </div>
                            <div class="form-group">
                                <label class="form-label">GITHUB PROFILE URL</label>
                                <input type="url" class="form-input" id="input-github" value="{{ $data['contact_github'] ?? 'https://github.com/Irpanai' }}">
                            </div>
                        </div>
                        <div class="grid-2" style="margin-top: 16px;">
                            <div class="form-group">
                                <label class="form-label">BASE LOCATION (/card, /resume, /now)</label>
                                <input type="text" class="form-input" id="input-contact-location" value="{{ $data['contact_location'] ?? 'Banjarmasin, Indonesia' }}" placeholder="Banjarmasin, Indonesia">
                            </div>
                            <div class="form-group">
                                <label class="form-label">PHONE / WHATSAPP (VCARD .VCF)</label>
                                <input type="text" class="form-input" id="input-contact-phone" value="{{ $data['contact_phone'] ?? '' }}" placeholder="+62 812-xxxx-xxxx">
                            </div>
                            <div class="form-group">
                                <label class="form-label">LINKEDIN PROFILE URL</label>
                                <input type="url" class="form-input" id="input-contact-linkedin" value="{{ $data['contact_linkedin'] ?? '' }}" placeholder="https://linkedin.com/in/...">
                            </div>
                            <div class="form-group">
                                <label class="form-label">INSTAGRAM URL</label>
                                <input type="url" class="form-input" id="input-contact-instagram" value="{{ $data['contact_instagram'] ?? '' }}" placeholder="https://instagram.com/...">
                            </div>
                        </div>
                        <div class="grid-2" style="margin-top: 16px;">
                            <div class="form-group">
                                <label class="form-label">TELEGRAM BOT TOKEN (OPTIONAL REAL-TIME NOTIF)</label>
                                <input type="text" class="form-input" id="input-telegram-token" value="{{ $data['telegram_bot_token'] ?? '' }}" placeholder="123456789:AAH...">
                            </div>
                            <div class="form-group">
                                <label class="form-label">TELEGRAM CHAT ID</label>
                                <input type="text" class="form-input" id="input-telegram-chat-id" value="{{ $data['telegram_chat_id'] ?? '' }}" placeholder="e.g. 987654321">
                            </div>
                        </div>
                        <div style="margin-top: 14px; display: flex; flex-wrap: wrap; align-items: center; gap: 10px;">
                            <button type="button" onclick="testTelegramNotif()" class="btn btn-outline mono text-xs" style="padding: 6px 12px; border-color: #34d399; color: #34d399;">TEST TELEGRAM NOTIF</button>
                            <button type="button" onclick="registerTelegramWebhook()" class="btn btn-outline mono text-xs" style="padding: 6px 12px; border-color: #3b82f6; color: #60a5fa;">SET TELEGRAM WEBHOOK</button>
                            <span id="telegram-test-status" class="mono text-xs text-muted"></span>
                        </div>
                        <p class="mono text-xs text-muted" style="margin-top: 10px;">
                            Setiap pesan baru dari form Start a Collaboration akan otomatis dikirim ke Gmail (via SMTP .env) dan Telegram Bot jika token &amp; chat ID diisi.
                        </p>
                    </div>
                </div>

                <!-- SEC 8: LIFE JOURNEY -->
                <div class="card editor-section" id="sec-journey" style="display: none;">
                    <div class="card-header">
                        <div class="d-flex align-center">
                            <span class="badge mono text-xs">SEC 8</span>
                            <h2 style="font-size: 13px; font-weight: 600;">Life Journey Timeline (/journey)</h2>
                        </div>
                        <button type="button" class="btn btn-outline mono text-xs" style="padding: 4px 8px;" onclick="addJourneyRow()">+ ADD MILESTONE</button>
                    </div>
                    <div class="card-body" id="journey-container">
                        @foreach(($data['journeys'] ?? []) as $i => $item)
                        <div class="journey-item grid-2" style="background: var(--bg-input); padding: 16px; margin-bottom: 16px; border: 1px solid var(--border);">
                            <div class="form-group"><label class="form-label">Year</label><input type="text" class="form-input j-year" value="{{ $item['year'] ?? '' }}"></div>
                            <div class="form-group"><label class="form-label">Link</label><input type="text" class="form-input j-link" value="{{ $item['link'] ?? '/#portfolio' }}"></div>
                            <div class="form-group"><label class="form-label">Tag EN</label><input type="text" class="form-input j-tag-en" value="{{ $item['tag_en'] ?? '' }}"></div>
                            <div class="form-group"><label class="form-label">Tag ID</label><input type="text" class="form-input j-tag-id" value="{{ $item['tag_id'] ?? '' }}"></div>
                            <div class="form-group"><label class="form-label">Title EN</label><input type="text" class="form-input j-title-en" value="{{ $item['title_en'] ?? '' }}"></div>
                            <div class="form-group"><label class="form-label">Title ID</label><input type="text" class="form-input j-title-id" value="{{ $item['title_id'] ?? '' }}"></div>
                            <div class="form-group"><label class="form-label">Badge EN</label><input type="text" class="form-input j-badge-en" value="{{ $item['badge_en'] ?? '' }}"></div>
                            <div class="form-group"><label class="form-label">Badge ID</label><input type="text" class="form-input j-badge-id" value="{{ $item['badge_id'] ?? '' }}"></div>
                            <div class="form-group"><label class="form-label">Meta EN</label><input type="text" class="form-input j-meta-en" value="{{ $item['meta_en'] ?? '' }}"></div>
                            <div class="form-group"><label class="form-label">Meta ID</label><input type="text" class="form-input j-meta-id" value="{{ $item['meta_id'] ?? '' }}"></div>
                            <div class="form-group"><label class="form-label">Callout EN</label><input type="text" class="form-input j-callout-en" value="{{ $item['callout_en'] ?? '' }}"></div>
                            <div class="form-group"><label class="form-label">Callout ID</label><input type="text" class="form-input j-callout-id" value="{{ $item['callout_id'] ?? '' }}"></div>
                            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Image URL</label><input type="text" class="form-input j-image" value="{{ $item['image'] ?? '' }}"></div>
                            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Description EN</label><textarea class="form-input j-desc-en" rows="2">{{ $item['desc_en'] ?? '' }}</textarea></div>
                            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Description ID</label><textarea class="form-input j-desc-id" rows="2">{{ $item['desc_id'] ?? '' }}</textarea></div>
                            <button type="button" class="btn btn-outline text-xs" style="grid-column: span 2; border-color: #ef4444; color: #ef4444;" onclick="this.parentElement.remove()">Remove</button>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- SEC 9: ENGINEERING NOTES -->
                <div class="card editor-section" id="sec-notes" style="display: none;">
                    <div class="card-header">
                        <div class="d-flex align-center">
                            <span class="badge mono text-xs">SEC 9</span>
                            <h2 style="font-size: 13px; font-weight: 600;">Engineering Notes (/notes)</h2>
                        </div>
                        <button type="button" class="btn btn-outline mono text-xs" style="padding: 4px 10px;" onclick="addNoteRow()">+ ADD NOTE</button>
                    </div>
                    <div class="card-body">
                        <div id="notes-editor-container">
                            @foreach(($data['notes'] ?? []) as $note)
                            <div class="note-item grid-2" style="background: var(--bg-input); padding: 16px; margin-bottom: 12px; border: 1px solid var(--border); border-radius: 10px;">
                                <div class="form-group"><label class="form-label">Slug (URL)</label><input type="text" class="form-input n-slug" value="{{ $note['slug'] ?? '' }}"></div>
                                <div class="form-group"><label class="form-label">Tag</label><input type="text" class="form-input n-tag" value="{{ $note['tag'] ?? 'ENGINEERING' }}"></div>
                                <div class="form-group"><label class="form-label">Published Date</label><input type="text" class="form-input n-date" value="{{ $note['published_at'] ?? date('Y-m-d') }}"></div>
                                <div class="form-group"><label class="form-label">Read Time</label><input type="text" class="form-input n-read" value="{{ $note['read_time'] ?? '4 MIN READ' }}"></div>
                                <div class="form-group"><label class="form-label">Title EN</label><input type="text" class="form-input n-title-en" value="{{ $note['title_en'] ?? '' }}"></div>
                                <div class="form-group"><label class="form-label">Title ID</label><input type="text" class="form-input n-title-id" value="{{ $note['title_id'] ?? '' }}"></div>
                                <div class="form-group" style="grid-column: span 2;"><label class="form-label">Excerpt EN</label><textarea class="form-input n-excerpt-en" rows="2">{{ $note['excerpt_en'] ?? '' }}</textarea></div>
                                <div class="form-group" style="grid-column: span 2;"><label class="form-label">Excerpt ID</label><textarea class="form-input n-excerpt-id" rows="2">{{ $note['excerpt_id'] ?? '' }}</textarea></div>
                                <div class="form-group" style="grid-column: span 2;"><label class="form-label">Content EN (Markdown ## / ### / -)</label><textarea class="form-input n-content-en mono" rows="4" style="font-size: 12px;">{{ $note['content_en'] ?? '' }}</textarea></div>
                                <div class="form-group" style="grid-column: span 2;"><label class="form-label">Content ID (Markdown ## / ### / -)</label><textarea class="form-input n-content-id mono" rows="4" style="font-size: 12px;">{{ $note['content_id'] ?? '' }}</textarea></div>
                                <div class="d-flex justify-between align-center" style="grid-column: span 2;">
                                    <label class="mono text-xs" style="display: flex; align-items: center; gap: 6px; cursor: pointer;"><input type="checkbox" class="n-published" {{ ($note['published'] ?? true) ? 'checked' : '' }}> Published</label>
                                    <button type="button" class="btn btn-outline text-xs" style="border-color: #ef4444; color: #ef4444;" onclick="this.closest('.note-item').remove()">Remove Note</button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- SEC 10: TESTIMONIALS & PUBLIC MODERATION -->
                <div class="card editor-section" id="sec-testimonials" style="display: none;">
                    <div class="card-header">
                        <div class="d-flex align-center">
                            <span class="badge mono text-xs">SEC 10</span>
                            <h2 style="font-size: 13px; font-weight: 600;">Testimonials &amp; Moderation Queue (#testimonials)</h2>
                        </div>
                        <button type="button" class="btn btn-outline mono text-xs" style="padding: 4px 10px;" onclick="addTestimonialRow()">+ ADD TESTIMONIAL</button>
                    </div>
                    <div class="card-body">
                        @if(isset($submittedTestimonials) && count($submittedTestimonials) > 0)
                        <div style="margin-bottom: 20px; background: #0d0d0d; border: 1px solid rgba(245, 158, 11, 0.35); border-radius: 10px; padding: 14px;">
                            <div class="mono text-xs" style="color: #f59e0b; margin-bottom: 10px;">PUBLIC SUBMISSIONS ({{ count($submittedTestimonials) }}) — ACC / TOLAK AGAR TAMPIL DI WEB</div>
                            @foreach($submittedTestimonials as $sub)
                            <div id="sub-testi-{{ $sub->id }}" style="background: var(--bg-input); border: 1px solid var(--border); border-radius: 8px; padding: 12px; margin-bottom: 8px;">
                                <div class="d-flex justify-between align-center" style="flex-wrap: wrap; gap: 8px; margin-bottom: 6px;">
                                    <div>
                                        <strong style="color: #fff; font-size: 13px;">{{ $sub->name }}</strong>
                                        <span class="mono text-xs text-muted"> • {{ $sub->role ?: 'Client' }} ({{ $sub->project ?: 'Project' }}) • {{ str_repeat('★', (int) $sub->rating) }}</span>
                                    </div>
                                    <span id="sub-testi-badge-{{ $sub->id }}" class="badge mono text-xs" style="background: {{ $sub->status === 'approved' ? 'rgba(16,185,129,0.2)' : ($sub->status === 'rejected' ? 'rgba(239,68,68,0.2)' : 'rgba(245,158,11,0.2)') }}; color: {{ $sub->status === 'approved' ? '#34d399' : ($sub->status === 'rejected' ? '#ef4444' : '#f59e0b') }};">{{ strtoupper($sub->status) }}</span>
                                </div>
                                <p style="font-size: 13px; color: #d4d4d8; margin: 0 0 10px 0;">"{{ $sub->quote }}"</p>
                                <div class="d-flex gap-2" style="flex-wrap: wrap;">
                                    <button type="button" onclick="moderateTestimonial({{ $sub->id }}, 'approved')" class="btn btn-outline mono text-xs" style="padding: 4px 10px; border-color: #34d399; color: #34d399;">ACC / APPROVE</button>
                                    <button type="button" onclick="moderateTestimonial({{ $sub->id }}, 'rejected')" class="btn btn-outline mono text-xs" style="padding: 4px 10px; border-color: #f59e0b; color: #f59e0b;">REJECT</button>
                                    <button type="button" onclick="deleteSubmittedTestimonial({{ $sub->id }})" class="btn btn-outline mono text-xs" style="padding: 4px 10px; border-color: #ef4444; color: #ef4444;">DELETE</button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                        <div id="testimonials-editor-container">
                            @foreach(($data['testimonials'] ?? []) as $t)
                            <div class="testimonial-item grid-2" style="background: var(--bg-input); padding: 16px; margin-bottom: 12px; border: 1px solid var(--border); border-radius: 10px;">
                                <div class="form-group"><label class="form-label">Name</label><input type="text" class="form-input t-name" value="{{ $t['name'] ?? '' }}"></div>
                                <div class="form-group"><label class="form-label">Project</label><input type="text" class="form-input t-project" value="{{ $t['project'] ?? '' }}"></div>
                                <div class="form-group"><label class="form-label">Role EN</label><input type="text" class="form-input t-role-en" value="{{ $t['role_en'] ?? '' }}"></div>
                                <div class="form-group"><label class="form-label">Role ID</label><input type="text" class="form-input t-role-id" value="{{ $t['role_id'] ?? '' }}"></div>
                                <div class="form-group"><label class="form-label">Rating (1–5)</label><input type="number" min="1" max="5" class="form-input t-rating" value="{{ $t['rating'] ?? 5 }}"></div>
                                <div class="form-group" style="display: flex; align-items: flex-end;"><button type="button" class="btn btn-outline text-xs" style="border-color: #ef4444; color: #ef4444; width: 100%;" onclick="this.closest('.testimonial-item').remove()">Remove</button></div>
                                <div class="form-group" style="grid-column: span 2;"><label class="form-label">Quote EN</label><textarea class="form-input t-quote-en" rows="2">{{ $t['quote_en'] ?? '' }}</textarea></div>
                                <div class="form-group" style="grid-column: span 2;"><label class="form-label">Quote ID</label><textarea class="form-input t-quote-id" rows="2">{{ $t['quote_id'] ?? '' }}</textarea></div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- SEC 11: CERTIFICATES & AWARDS -->
                <div class="card editor-section" id="sec-credentials" style="display: none;">
                    <div class="card-header">
                        <div class="d-flex align-center">
                            <span class="badge mono text-xs">SEC 11</span>
                            <h2 style="font-size: 13px; font-weight: 600;">Certificates &amp; Awards Vault (/certificates)</h2>
                        </div>
                        <button type="button" class="btn btn-outline mono text-xs" style="padding: 4px 10px;" onclick="addCredentialRow()">+ ADD CREDENTIAL</button>
                    </div>
                    <div class="card-body">
                        <div id="credentials-editor-container">
                            @foreach(($data['credentials'] ?? []) as $c)
                            <div class="credential-item grid-2" style="background: var(--bg-input); padding: 16px; margin-bottom: 12px; border: 1px solid var(--border); border-radius: 10px;">
                                <div class="form-group">
                                    <label class="form-label">Type</label>
                                    <select class="form-input c-type">
                                        <option value="CERTIFICATION" {{ strtoupper($c['type'] ?? '') === 'CERTIFICATION' ? 'selected' : '' }}>CERTIFICATION</option>
                                        <option value="AWARD" {{ strtoupper($c['type'] ?? '') === 'AWARD' ? 'selected' : '' }}>AWARD</option>
                                    </select>
                                </div>
                                <div class="form-group"><label class="form-label">Year</label><input type="text" class="form-input c-year" value="{{ $c['year'] ?? '' }}"></div>
                                <div class="form-group"><label class="form-label">Issuer</label><input type="text" class="form-input c-issuer" value="{{ $c['issuer'] ?? '' }}"></div>
                                <div class="form-group"><label class="form-label">Credential ID</label><input type="text" class="form-input c-id" value="{{ $c['credential_id'] ?? '' }}"></div>
                                <div class="form-group"><label class="form-label">Title EN</label><input type="text" class="form-input c-title-en" value="{{ $c['title_en'] ?? '' }}"></div>
                                <div class="form-group"><label class="form-label">Title ID</label><input type="text" class="form-input c-title-id" value="{{ $c['title_id'] ?? '' }}"></div>
                                <div class="form-group" style="grid-column: span 2;"><label class="form-label">Verify URL (Optional)</label><input type="url" class="form-input c-verify" value="{{ $c['verify_url'] ?? '' }}"></div>
                                <div class="form-group" style="grid-column: span 2;"><label class="form-label">Summary EN</label><textarea class="form-input c-summary-en" rows="2">{{ $c['summary_en'] ?? '' }}</textarea></div>
                                <div class="form-group" style="grid-column: span 2;"><label class="form-label">Summary ID</label><textarea class="form-input c-summary-id" rows="2">{{ $c['summary_id'] ?? '' }}</textarea></div>
                                <button type="button" class="btn btn-outline text-xs" style="grid-column: span 2; border-color: #ef4444; color: #ef4444;" onclick="this.closest('.credential-item').remove()">Remove Credential</button>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- SEC 12: NOW & CHANGELOG -->
                @php $nowData = $data['now'] ?? []; @endphp
                <div class="card editor-section" id="sec-now" style="display: none;">
                    <div class="card-header">
                        <div class="d-flex align-center">
                            <span class="badge mono text-xs">SEC 12</span>
                            <h2 style="font-size: 13px; font-weight: 600;">Now &amp; Changelog (/now)</h2>
                        </div>
                        <button type="button" class="btn btn-outline mono text-xs" style="padding: 4px 10px;" onclick="addChangelogRow()">+ ADD CHANGELOG</button>
                    </div>
                    <div class="card-body" id="now-editor">
                        <div class="grid-2" style="margin-bottom: 12px;">
                            <div class="form-group"><label class="form-label">Updated Date</label><input type="text" id="now-updated-at" class="form-input" value="{{ $nowData['updated_at'] ?? date('Y-m-d') }}"></div>
                            <div class="form-group"><label class="form-label">Location</label><input type="text" id="now-location" class="form-input" value="{{ $nowData['location'] ?? 'Banjarmasin, Indonesia' }}"></div>
                            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Current Focus EN (1 item per line)</label><textarea id="now-focus-en" class="form-input" rows="3">{{ implode("\n", $nowData['focus_en'] ?? []) }}</textarea></div>
                            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Current Focus ID (1 item per line)</label><textarea id="now-focus-id" class="form-input" rows="3">{{ implode("\n", $nowData['focus_id'] ?? []) }}</textarea></div>
                        </div>
                        <div id="now-changelog-container">
                            @foreach(($nowData['changelog'] ?? []) as $chg)
                            <div class="changelog-item grid-2" style="background: var(--bg-input); padding: 12px; margin-bottom: 8px; border: 1px solid var(--border); border-radius: 8px;">
                                <div class="form-group"><label class="form-label">Date</label><input type="text" class="form-input chg-date" value="{{ $chg['date'] ?? '' }}"></div>
                                <div class="form-group"><label class="form-label">Title</label><input type="text" class="form-input chg-title" value="{{ $chg['title'] ?? '' }}"></div>
                                <button type="button" class="btn btn-outline text-xs" style="grid-column: span 2; border-color: #ef4444; color: #ef4444;" onclick="this.parentElement.remove()">Remove Entry</button>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- SEC 13: ACCOUNT SECURITY -->
                <div class="card editor-section" id="sec-account" style="display: none;">
                    <div class="card-header">
                        <div class="d-flex align-center">
                            <span class="badge mono text-xs" style="background: rgba(16,185,129,0.16); color: #34d399; border: 1px solid rgba(16,185,129,0.35);">SEC 13</span>
                            <h2 style="font-size: 13px; font-weight: 600;">CMS Account &amp; Password Security</h2>
                        </div>
                        <span class="mono text-xs text-muted">AUTH CREDENTIALS</span>
                    </div>
                    <div class="card-body">
                        <p class="text-muted text-xs" style="margin-bottom: 16px;">
                            Update your administrator display name, login email, or password. Your current password is required to authorize any credential change.
                        </p>
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">ADMIN DISPLAY NAME</label>
                                <input type="text" id="acc-name" class="form-input" value="{{ auth()->user()?->name ?? 'M. Irfan Akbar' }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">LOGIN EMAIL ADDRESS</label>
                                <input type="email" id="acc-email" class="form-input" value="{{ auth()->user()?->email ?? '' }}">
                            </div>
                            <div class="form-group" style="grid-column: span 2;">
                                <label class="form-label">CURRENT PASSWORD <span style="color: #34d399;">*REQUIRED TO CONFIRM</span></label>
                                <input type="password" id="acc-current-password" class="form-input" placeholder="Enter current password">
                            </div>
                            <div class="form-group">
                                <label class="form-label">NEW PASSWORD (OPTIONAL — MIN 8 CHARS)</label>
                                <input type="password" id="acc-new-password" class="form-input" placeholder="Leave blank to keep current password">
                            </div>
                            <div class="form-group">
                                <label class="form-label">CONFIRM NEW PASSWORD</label>
                                <input type="password" id="acc-new-password-confirmation" class="form-input" placeholder="Repeat new password">
                            </div>
                        </div>
                        <div class="d-flex justify-between align-center" style="margin-top: 12px; flex-wrap: wrap; gap: 10px;">
                            <span id="acc-status" class="mono text-xs" style="color: #34d399;"></span>
                            <button type="button" onclick="updateAdminAccount()" id="btn-update-account" class="btn btn-white mono text-xs" style="padding: 8px 18px;">
                                UPDATE CREDENTIALS
                            </button>
                        </div>
                    </div>
                </div>

                <!-- SEC 14: CLIENT TRACKER -->
                <div class="card editor-section" id="sec-tracker" style="display: none;">
                    <div class="card-header">
                        <div class="d-flex align-center">
                            <span class="badge mono text-xs" style="background: rgba(16,185,129,0.16); color: #34d399; border: 1px solid rgba(16,185,129,0.35);">SEC 14</span>
                            <h2 style="font-size: 13px; font-weight: 600;">Client Project Progress Tracker (/track)</h2>
                        </div>
                        <a href="{{ route('track.show') }}" target="_blank" class="btn btn-outline mono text-xs" style="padding: 4px 10px; text-decoration: none;">OPEN /track &nearr;</a>
                    </div>
                    <div class="card-body">
                        <div class="grid-2" style="background: var(--bg-input); padding: 16px; border: 1px solid var(--border); border-radius: 10px; margin-bottom: 18px;">
                            <div class="form-group"><label class="form-label">TRACKING CODE (e.g. MIA-2026-01)</label><input type="text" id="tr-code" class="form-input mono" placeholder="MIA-2026-01"></div>
                            <div class="form-group"><label class="form-label">CLIENT NAME</label><input type="text" id="tr-client" class="form-input" placeholder="PT / Client Name"></div>
                            <div class="form-group"><label class="form-label">PROJECT TITLE</label><input type="text" id="tr-title" class="form-input" placeholder="Web Platform / Mobile App"></div>
                            <div class="form-group"><label class="form-label">STATUS</label>
                                <select id="tr-status" class="form-input">
                                    <option value="planning">PLANNING</option>
                                    <option value="in_progress" selected>IN PROGRESS</option>
                                    <option value="review">REVIEW</option>
                                    <option value="completed">COMPLETED</option>
                                </select>
                            </div>
                            <div class="form-group"><label class="form-label">PROGRESS (0–100%)</label><input type="number" id="tr-progress" min="0" max="100" class="form-input" value="45"></div>
                            <div class="form-group"><label class="form-label">CURRENT PHASE</label><input type="text" id="tr-phase" class="form-input" placeholder="Backend API &amp; Auth"></div>
                            <div class="form-group" style="grid-column: span 2;"><label class="form-label">ETA / DELIVERY DATE</label><input type="text" id="tr-eta" class="form-input" placeholder="2026-12-30"></div>
                            <div class="form-group" style="grid-column: span 2;"><label class="form-label">MILESTONES (1 PER LINE — PREFIX [x] FOR DONE)</label><textarea id="tr-milestones" class="form-input mono" rows="4" style="font-size: 11px;" placeholder="[x] UI/UX Wireframe &amp; Database Schema&#10;[x] Core Authentication &amp; CMS&#10;[ ] Payment &amp; Deployment"></textarea></div>
                            <div class="form-group" style="grid-column: span 2;"><label class="form-label">LATEST ENGINEER NOTE</label><textarea id="tr-notes" class="form-input" rows="2" placeholder="Latest update for the client..."></textarea></div>
                            <div class="d-flex justify-between align-center" style="grid-column: span 2;">
                                <span id="tr-save-status" class="mono text-xs" style="color: #34d399;"></span>
                                <button type="button" onclick="saveClientTracker()" class="btn btn-white mono text-xs" style="padding: 8px 16px;">SAVE / UPDATE TRACKER</button>
                            </div>
                        </div>

                        <div id="tracker-list" style="display: flex; flex-direction: column; gap: 10px;">
                            @forelse(($clientProjects ?? []) as $cp)
                            <div id="cp-row-{{ $cp->id }}" style="background: var(--bg-input); border: 1px solid var(--border); border-radius: 10px; padding: 14px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                                <div>
                                    <div class="mono text-xs" style="color: #34d399;">{{ $cp->tracking_code }} · {{ strtoupper($cp->status) }} ({{ $cp->progress }}%)</div>
                                    <div style="font-weight: 600; font-size: 14px; color: #fff;">{{ $cp->project_title }} <span class="text-xs text-muted">— {{ $cp->client_name }}</span></div>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('track.show', $cp->tracking_code) }}" target="_blank" class="btn btn-outline mono text-xs" style="padding: 4px 10px; text-decoration: none;">VIEW &nearr;</a>
                                    <button type="button" onclick="deleteClientTracker({{ $cp->id }})" class="btn btn-outline mono text-xs" style="padding: 4px 10px; border-color: #ef4444; color: #ef4444;">DELETE</button>
                                </div>
                            </div>
                            @empty
                            <div class="text-xs text-muted mono">No client tracking projects created yet.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- SEC 15: GUESTBOOK -->
                <div class="card editor-section" id="sec-guestbook" style="display: none;">
                    <div class="card-header">
                        <div class="d-flex align-center">
                            <span class="badge mono text-xs" style="background: rgba(16,185,129,0.16); color: #34d399; border: 1px solid rgba(16,185,129,0.35);">SEC 15</span>
                            <h2 style="font-size: 13px; font-weight: 600;">Developer Guestbook Wall (/guestbook)</h2>
                        </div>
                        <a href="{{ route('guestbook.index') }}" target="_blank" class="btn btn-outline mono text-xs" style="padding: 4px 10px; text-decoration: none;">OPEN /guestbook &nearr;</a>
                    </div>
                    <div class="card-body">
                        @if(isset($guestbookEntries) && count($guestbookEntries) > 0)
                            <div style="display: flex; flex-direction: column; gap: 10px;">
                                @foreach($guestbookEntries as $gb)
                                <div id="gb-cms-{{ $gb->id }}" style="background: var(--bg-input); border: 1px solid var(--border); border-radius: 10px; padding: 14px; display: flex; justify-content: space-between; align-items: flex-start; gap: 12px;">
                                    <div>
                                        <div style="font-size: 13px; font-weight: 600; color: #fff;">{{ $gb->name }} <span class="badge mono text-xs" style="margin-left: 6px;">{{ $gb->role_badge }}</span></div>
                                        <div style="font-size: 12px; color: #a1a1aa; margin-top: 6px;">{{ $gb->message }}</div>
                                    </div>
                                    <button type="button" onclick="deleteGuestbookEntry({{ $gb->id }})" class="btn btn-outline mono text-xs" style="padding: 4px 10px; border-color: #ef4444; color: #ef4444; shrink: 0;">DELETE</button>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-xs text-muted mono">No guestbook signatures yet.</div>
                        @endif
                    </div>
                </div>

                <!-- INBOX SECTION -->
                <div class="card editor-section" id="sec-inbox" style="display: none;">
                    <div class="card-header" style="flex-wrap: wrap; gap: 10px;">
                        <div class="d-flex align-center">
                            <span class="badge mono text-xs" style="background: #3b82f6; color: white; border: none;">PIPELINE</span>
                            <h2 style="font-size: 13px; font-weight: 600;">Inbox &amp; Inquiries</h2>
                        </div>
                        <div class="d-flex gap-2" style="flex-wrap: wrap; align-items: center;">
                            <button type="button" class="btn btn-white mono text-xs inq-filter-btn" data-status="all" onclick="filterInquiries('all', this)" style="padding: 4px 10px;">ALL ({{ count($inquiries ?? []) }})</button>
                            <button type="button" class="btn btn-outline mono text-xs inq-filter-btn" data-status="new" onclick="filterInquiries('new', this)" style="padding: 4px 10px;">NEW</button>
                            <button type="button" class="btn btn-outline mono text-xs inq-filter-btn" data-status="contacted" onclick="filterInquiries('contacted', this)" style="padding: 4px 10px;">CONTACTED</button>
                            <button type="button" class="btn btn-outline mono text-xs inq-filter-btn" data-status="in_progress" onclick="filterInquiries('in_progress', this)" style="padding: 4px 10px;">IN PROGRESS</button>
                            <button type="button" class="btn btn-outline mono text-xs inq-filter-btn" data-status="archived" onclick="filterInquiries('archived', this)" style="padding: 4px 10px;">ARCHIVED</button>
                        </div>
                    </div>
                    <div class="card-body" style="padding: 0;">
                        @if(isset($inquiries) && count($inquiries) > 0)
                            <div style="display: flex; flex-direction: column;">
                                @foreach($inquiries as $msg)
                                @php $msgStatus = $msg->status ?? ($msg->is_read ? 'contacted' : 'new'); @endphp
                                <div id="msg-{{ $msg->id }}" class="inquiry-row" data-status="{{ $msgStatus }}" style="padding: 24px; border-bottom: 1px solid var(--border); background: {{ $msg->is_read ? 'transparent' : 'rgba(59, 130, 246, 0.05)' }}; transition: background 0.3s;">
                                    <div class="d-flex justify-between" style="margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
                                        <div>
                                            <div style="font-size: 16px; font-weight: 700; color: white;">{{ $msg->name }}</div>
                                            <div class="mono text-xs" style="color: #a1a1aa; margin-top: 4px;">
                                                <a href="mailto:{{ $msg->email }}" style="color: #3b82f6; text-decoration: none;">{{ $msg->email }}</a> • {{ $msg->created_at->diffForHumans() }}
                                            </div>
                                        </div>
                                        <div class="d-flex gap-2" style="align-items: center;">
                                            <span id="status-badge-{{ $msg->id }}" class="badge mono text-xs" style="background: rgba(16,185,129,0.15); color: #34d399; border-color: rgba(16,185,129,0.35);">{{ strtoupper(str_replace('_', ' ', $msgStatus)) }}</span>
                                            <span class="badge mono text-xs" style="background: #222; border-color: #333;">{{ $msg->category ?? 'General' }}</span>
                                        </div>
                                    </div>
                                    <div style="font-size: 14px; line-height: 1.6; color: #d4d4d8; background: #111; padding: 16px; border-radius: 8px; border: 1px solid #222; margin-bottom: 16px;">
                                        {!! nl2br(e($msg->message)) !!}
                                    </div>
                                    <div class="d-flex gap-2" style="flex-wrap: wrap; align-items: center;">
                                        <select id="status-select-{{ $msg->id }}" onchange="updateInquiryStatus({{ $msg->id }}, this.value)" class="form-input mono text-xs" style="width: auto; padding: 6px 10px;">
                                            <option value="new" {{ $msgStatus === 'new' ? 'selected' : '' }}>Status: NEW</option>
                                            <option value="contacted" {{ $msgStatus === 'contacted' ? 'selected' : '' }}>Status: CONTACTED</option>
                                            <option value="in_progress" {{ $msgStatus === 'in_progress' ? 'selected' : '' }}>Status: IN PROGRESS</option>
                                            <option value="archived" {{ $msgStatus === 'archived' ? 'selected' : '' }}>Status: ARCHIVED</option>
                                        </select>
                                        <button type="button" class="btn btn-outline text-xs mono" onclick="toggleInquiryReply({{ $msg->id }})" style="padding: 6px 12px; border-color: #34d399; color: #34d399;">&#9993; REPLY VIA EMAIL</button>
                                        @if(!$msg->is_read)
                                        <button class="btn btn-white text-xs mono" onclick="markAsRead({{ $msg->id }})" id="btn-read-{{ $msg->id }}" style="padding: 6px 12px;">MARK AS READ</button>
                                        @endif
                                        <button class="btn btn-outline text-xs mono" onclick="deleteInquiry({{ $msg->id }})" style="padding: 6px 12px; border-color: #ef4444; color: #ef4444;">DELETE</button>
                                    </div>
                                    <div id="reply-box-{{ $msg->id }}" style="display: none; margin-top: 14px; padding: 16px; border-radius: 10px; background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.25);">
                                        <div class="mono text-xs" style="color: #34d399; margin-bottom: 10px;">DIRECT EMAIL REPLY &rarr; {{ $msg->email }}</div>
                                        <div class="form-group" style="margin-bottom: 10px;">
                                            <label class="form-label">SUBJECT</label>
                                            <input type="text" id="reply-subject-{{ $msg->id }}" class="form-input" value="Re: {{ $msg->category ?? 'Portfolio Collaboration' }} — {{ $data['hero_name'] ?? 'Muhammad Irfan Akbar' }}">
                                        </div>
                                        <div class="form-group" style="margin-bottom: 10px;">
                                            <label class="form-label">MESSAGE</label>
                                            <textarea id="reply-body-{{ $msg->id }}" class="form-input" rows="4" placeholder="Halo {{ $msg->name }}, terima kasih sudah menghubungi saya..."></textarea>
                                        </div>
                                        <div class="d-flex justify-between align-center" style="flex-wrap: wrap; gap: 10px;">
                                            <span id="reply-status-{{ $msg->id }}" class="mono text-xs" style="color: #34d399;"></span>
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn btn-ghost mono text-xs" onclick="toggleInquiryReply({{ $msg->id }})">CANCEL</button>
                                                <button type="button" id="btn-send-reply-{{ $msg->id }}" class="btn btn-white mono text-xs" onclick="sendInquiryReply({{ $msg->id }})" style="padding: 6px 16px;">SEND EMAIL &nearr;</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div style="padding: 48px; text-align: center; color: #71717a;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" style="margin: 0 auto 16px auto; opacity: 0.5;"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                                <div style="font-weight: 500;">No inquiries found.</div>
                                <div class="text-xs mt-1">Incoming messages from the landing page will appear here.</div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- AI CHAT LOGS SECTION -->
                <div class="card editor-section" id="sec-chat-logs" style="display: none;">
                    <div class="card-header" style="flex-wrap: wrap; gap: 10px;">
                        <div class="d-flex align-center">
                            <span class="badge mono text-xs" style="background: rgba(16,185,129,0.16); color: #34d399; border: 1px solid rgba(16,185,129,0.35);">AI BOT</span>
                            <h2 style="font-size: 13px; font-weight: 600;">AI Chat Logs ({{ count($chatLogs ?? []) }})</h2>
                        </div>
                        <div class="d-flex gap-2" style="flex-wrap: wrap; align-items: center;">
                            <input type="search" id="chat-log-search" placeholder="Search chat..." oninput="filterChatLogs()" class="form-input mono text-xs" style="width: 150px; padding: 5px 10px;">
                            <button type="button" class="btn btn-white mono text-xs chat-src-btn" data-src="all" onclick="setChatLogSource('all', this)" style="padding: 4px 10px;">ALL</button>
                            <button type="button" class="btn btn-outline mono text-xs chat-src-btn" data-src="gemini" onclick="setChatLogSource('gemini', this)" style="padding: 4px 10px;">GEMINI</button>
                            <button type="button" class="btn btn-outline mono text-xs chat-src-btn" data-src="local" onclick="setChatLogSource('local', this)" style="padding: 4px 10px;">LOCAL</button>
                            <a href="{{ route('chatlogs.export') }}" class="btn btn-outline mono text-xs" style="padding: 4px 10px; text-decoration: none;">EXPORT CSV</a>
                            <button type="button" onclick="clearChatLogs()" class="btn btn-outline mono text-xs" style="padding: 4px 10px; border-color: #ef4444; color: #ef4444;">CLEAR ALL</button>
                        </div>
                    </div>
                    <div class="card-body" style="padding: 0;" id="chat-logs-container">
                        @if(isset($chatLogs) && count($chatLogs) > 0)
                            <div style="display: flex; flex-direction: column;">
                                @foreach($chatLogs as $log)
                                <div id="chatlog-{{ $log->id }}" class="chat-log-row" data-source="{{ $log->source }}" data-search="{{ strtolower($log->user_message.' '.$log->bot_reply.' '.$log->lang) }}" style="padding: 20px 24px; border-bottom: 1px solid var(--border);">
                                    <div class="d-flex justify-between" style="margin-bottom: 10px; flex-wrap: wrap; gap: 8px;">
                                        <div class="mono text-xs text-muted">
                                            VISITOR #{{ $log->visitor_hash ?? 'anon' }} • {{ $log->created_at?->diffForHumans() }}
                                        </div>
                                        <div class="d-flex gap-2" style="align-items: center;">
                                            <span class="badge mono text-xs" style="background: {{ $log->source === 'gemini' ? 'rgba(16,185,129,0.16)' : '#222' }}; color: {{ $log->source === 'gemini' ? '#34d399' : '#a1a1aa' }};">{{ strtoupper($log->source) }}</span>
                                            <span class="badge mono text-xs" style="background: #222; border-color: #333;">{{ strtoupper($log->lang) }}</span>
                                            @if($log->response_ms)
                                            <span class="mono text-xs text-muted">{{ $log->response_ms }}ms</span>
                                            @endif
                                            <button type="button" onclick="deleteChatLog({{ $log->id }})" class="btn btn-outline mono text-xs" style="padding: 2px 8px; border-color: #ef4444; color: #ef4444;">DELETE</button>
                                        </div>
                                    </div>
                                    <div style="font-size: 13px; color: #fff; background: #161616; padding: 10px 14px; border-radius: 8px; border: 1px solid #262626; margin-bottom: 8px;">
                                        <span class="mono text-xs" style="color: #34d399;">USER:</span> {{ $log->user_message }}
                                    </div>
                                    <div style="font-size: 13px; line-height: 1.55; color: #d4d4d8; background: #101010; padding: 10px 14px; border-radius: 8px; border: 1px solid #202020;">
                                        <span class="mono text-xs text-muted">BOT:</span> {!! nl2br(e($log->bot_reply)) !!}
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div style="padding: 48px; text-align: center; color: #71717a;">
                                <div style="font-weight: 500;">No AI chat logs recorded yet.</div>
                                <div class="text-xs mt-1">Visitor conversations with the portfolio AI assistant will appear here.</div>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </main>
    
    <!-- RIGHT SIDEBAR (LIVE PREVIEW) -->
    <aside class="right-panel">
        <div class="right-header">
            <span class="mono text-xs text-muted d-flex align-center gap-1">
                <div style="width:6px; height:6px; border-radius:50%; background:#ef4444;" id="live-dot"></div>
                LIVE PREVIEW RENDER // <span id="clock">12:21H</span>
            </span>
        </div>
        
        <div class="preview-area">
            
            <div class="phone-mockup">
                <div class="d-flex justify-between" style="font-size: 8px; color: var(--text-sec); margin-bottom: 16px; font-family: var(--font-mono);">
                    <span>9:41</span>
                    <span>&#128246; 100%</span>
                </div>
                
                <div>
                    <div class="mono text-sec" style="font-size: 6px; margin-bottom: 16px; border-bottom: 1px solid #333; padding-bottom: 8px; display: flex; justify-content: space-between;">
                        <span id="preview-nav-name" style="text-transform: uppercase;">{{ $data['hero_name'] ?? '' }}</span>
                        <span>EN | ID &nbsp; &#9788;</span>
                    </div>
                    
                    <span class="mono text-sec" style="font-size: 6px; display:block; margin-bottom: 4px;">BASED IN YOGYAKARTA, ID</span>
                    
                    @php $isAvailable = ($data['hero_availability_status'] ?? '1') == '1'; @endphp
                    <div id="preview-availability-badge" style="display: flex; align-items: center; gap: 4px; font-family: var(--font-mono); font-size: 6px; color: var(--text-sec); text-transform: uppercase; margin-bottom: 8px;">
                        <span id="preview-availability-dot" style="width: 4px; height: 4px; border-radius: 50%; background: {{ $isAvailable ? '#10b981' : '#ef4444' }};"></span>
                        STATUS: <span id="preview-availability-text" style="color: var(--text-main); font-weight: bold;">{{ $isAvailable ? 'ONLINE' : 'BUSY' }}</span>
                    </div>

                    <h1 id="preview-hero-name" style="font-family: var(--font-sans); font-size: 18px; font-weight: 600; line-height: 1.1; margin-bottom: 8px; text-transform: uppercase; color: var(--text-main); word-break: break-word;">
                        {!! str_replace(' ', '<br>', e($data['hero_name'] ?? '')) !!}
                    </h1>
                    
                    <h2 id="preview-hero-role" style="font-size: 8px; color: #a0a0a5; font-weight: 500; margin-bottom: 12px;">{{ $data['hero_role'] ?? '' }}</h2>
                    
                    <p id="preview-hero-bio" style="font-size: 7px; color: #666; margin-bottom: 16px; line-height: 1.4; max-width: 90%;">{{ $data['hero_bio_en'] ?? '' }}</p>
                    
                    <div style="display: flex; gap: 4px;">
                        <div style="background: white; color: black; font-size: 6px; padding: 4px 8px; font-weight: 600;">Explore Projects</div>
                        <div style="border: 1px solid #444; color: white; font-size: 6px; padding: 4px 8px; font-weight: 600;">Download CV</div>
                    </div>
                </div>
            </div>
            
            <div class="stats-box">
                <h4 class="mono text-xs text-muted" style="margin-bottom: 16px;">ASSET & CONSISTENCY ENGINE</h4>
                <div class="stat-row">
                    <span class="text-sm font-medium d-flex align-center gap-1" style="color: var(--text-main);">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2"><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        Bilingual Completeness
                    </span>
                    <span class="mono text-xs text-muted" style="text-align: right;">100% ID/EN<br>SYNCHED</span>
                </div>
                <div class="stat-row">
                    <span class="text-sm font-medium d-flex align-center gap-1" style="color: var(--text-main);">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2"><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        Asset Payload Status
                    </span>
                    <span class="mono text-xs text-muted" style="text-align: right;">2.4MB /<br>OPTIMIZED</span>
                </div>
            </div>
            
        </div>
    </aside>

</div>

<script>
    function toggleCmsSidebar(forceState) {
        const sidebar = document.getElementById('cms-sidebar');
        const backdrop = document.getElementById('cms-sidebar-backdrop');
        if (!sidebar || !backdrop) return;
        const shouldOpen = typeof forceState === 'boolean' ? forceState : !sidebar.classList.contains('is-open');
        sidebar.classList.toggle('is-open', shouldOpen);
        backdrop.classList.toggle('is-open', shouldOpen);
    }

    // --- SIDEBAR SECTION NAVIGATION ---
    const sectionLinks = document.querySelectorAll('.sidebar-section-link');
    const editorSections = document.querySelectorAll('.editor-section');
    
    sectionLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            // Reset links
            sectionLinks.forEach(l => {
                l.classList.remove('active');
            });
            // Activate current
            link.classList.add('active');
            document.getElementById('nav-landing-page')?.classList.add('active');
            document.getElementById('nav-inbox')?.classList.remove('active');
            document.getElementById('nav-chat-logs')?.classList.remove('active');
            
            // Hide all sections
            editorSections.forEach(sec => sec.style.display = 'none');
            
            // Show targeted section
            const targetId = link.getAttribute('data-target');
            document.getElementById(targetId).style.display = 'block';
            toggleCmsSidebar(false);
        });
    });

    // --- TOGGLE AVAILABILITY ---
    function toggleAvailability() {
        const input = document.getElementById('input-hero-availability-status');
        const text = document.getElementById('availability-text');
        const ui = document.getElementById('availability-toggle-ui');
        const circle = document.getElementById('availability-toggle-circle');
        const previewDot = document.getElementById('preview-availability-dot');
        const previewStatus = document.getElementById('preview-availability-text');
        
        if (input.value === '1') {
            input.value = '0';
            text.innerText = 'UNAVAILABLE AT THE MOMENT';
            ui.style.background = '#333';
            circle.style.left = '2px';
            circle.style.background = '#888';
            if(previewDot) previewDot.style.background = '#ef4444';
            if(previewStatus) previewStatus.innerText = 'BUSY';
        } else {
            input.value = '1';
            text.innerText = 'AVAILABLE FOR FREELANCE & FULL TIME';
            ui.style.background = 'white';
            circle.style.left = '22px';
            circle.style.background = 'black';
            if(previewDot) previewDot.style.background = '#10b981';
            if(previewStatus) previewStatus.innerText = 'ONLINE';
        }
    }

    // --- REAL-TIME LIVE PREVIEW BINDING ---
    const inputs = {
        name: document.getElementById('input-hero-name'),
        role: document.getElementById('input-hero-role'),
        bioEn: document.getElementById('input-hero-bio-en'),
        bioId: document.getElementById('input-hero-bio-id')
    };
    
    const previews = {
        navName: document.getElementById('preview-nav-name'),
        heroName: document.getElementById('preview-hero-name'),
        heroRole: document.getElementById('preview-hero-role'),
        heroBio: document.getElementById('preview-hero-bio')
    };
    
    // Simulate live blink indicator
    setInterval(() => {
        const dot = document.getElementById('live-dot');
        dot.style.opacity = dot.style.opacity == 1 ? 0.3 : 1;
    }, 1000);

    // Update real-time clock
    setInterval(() => {
        const now = new Date();
        document.getElementById('clock').innerText = now.getHours() + ':' + String(now.getMinutes()).padStart(2, '0') + 'H';
    }, 1000);

    // Bind inputs to DOM
    if(inputs.name) {
        inputs.name.addEventListener('input', (e) => {
            previews.navName.innerText = e.target.value;
            // The mockup wraps the name with <br> for styling
            previews.heroName.innerHTML = e.target.value.replace(/ /g, '<br>');
        });
    }
    
    if(inputs.role) {
        inputs.role.addEventListener('input', (e) => {
            previews.heroRole.innerText = e.target.value;
        });
    }
    
    if(inputs.bioEn) {
        inputs.bioEn.addEventListener('input', (e) => {
            if(currentCmsLang === 'en') previews.heroBio.innerText = e.target.value;
        });
    }

    if(inputs.bioId) {
        inputs.bioId.addEventListener('input', (e) => {
            if(currentCmsLang === 'id') previews.heroBio.innerText = e.target.value;
        });
    }

    // --- SAVE AND PUBLISH (AJAX) ---
    document.getElementById('btn-save').addEventListener('click', () => {
        const btn = document.getElementById('btn-save');
        const statusText = document.getElementById('save-status-text');
        
        btn.innerText = 'Publishing...';
        
        // Gather payload (using current data as base, replacing edited fields)
        let payload = {!! json_encode($data) !!};
        
        payload.hero_name = document.getElementById('input-hero-name').value;
        payload.hero_role = document.getElementById('input-hero-role').value;
        payload.hero_availability_status = document.getElementById('input-hero-availability-status') ? document.getElementById('input-hero-availability-status').value : '1';
        payload.hero_image = document.getElementById('input-hero-image').value;
        payload.hero_image_align = document.getElementById('input-hero-image-align') ? document.getElementById('input-hero-image-align').value : '50';
        payload.hero_bio_en = document.getElementById('input-hero-bio-en').value;
        payload.hero_bio_id = document.getElementById('input-hero-bio-id').value;
        payload.contact_email = document.getElementById('input-contact').value;
        if (document.getElementById('input-github')) {
            payload.contact_github = document.getElementById('input-github').value;
        }
        if (document.getElementById('input-contact-location')) {
            payload.contact_location = document.getElementById('input-contact-location').value;
        }
        if (document.getElementById('input-contact-phone')) {
            payload.contact_phone = document.getElementById('input-contact-phone').value;
        }
        if (document.getElementById('input-contact-linkedin')) {
            payload.contact_linkedin = document.getElementById('input-contact-linkedin').value;
        }
        if (document.getElementById('input-contact-instagram')) {
            payload.contact_instagram = document.getElementById('input-contact-instagram').value;
        }
        if (document.getElementById('input-telegram-token')) {
            payload.telegram_bot_token = document.getElementById('input-telegram-token').value;
        }
        if (document.getElementById('input-telegram-chat-id')) {
            payload.telegram_chat_id = document.getElementById('input-telegram-chat-id').value;
        }
        payload.cv_file = document.getElementById('input-cv-file') ? document.getElementById('input-cv-file').value : '';
        
        if (document.getElementById('input-core-tools')) {
            payload.core_tools = document.getElementById('input-core-tools').value;
        }

        if (document.getElementById('input-evolution-title')) {
            payload.evolution_title_en = document.getElementById('input-evolution-title').value;
            payload.evolution_desc_en = document.getElementById('input-evolution-desc').value;
        }

        payload.notes_json = JSON.stringify(Array.from(document.querySelectorAll('.note-item')).map(el => ({
            slug: el.querySelector('.n-slug').value.trim(),
            tag: el.querySelector('.n-tag').value.trim(),
            published_at: el.querySelector('.n-date').value.trim(),
            read_time: el.querySelector('.n-read').value.trim(),
            title_en: el.querySelector('.n-title-en').value,
            title_id: el.querySelector('.n-title-id').value,
            excerpt_en: el.querySelector('.n-excerpt-en').value,
            excerpt_id: el.querySelector('.n-excerpt-id').value,
            content_en: el.querySelector('.n-content-en').value,
            content_id: el.querySelector('.n-content-id').value,
            published: el.querySelector('.n-published').checked,
        })));

        payload.testimonials_json = JSON.stringify(Array.from(document.querySelectorAll('.testimonial-item')).map(el => ({
            name: el.querySelector('.t-name').value,
            project: el.querySelector('.t-project').value,
            role_en: el.querySelector('.t-role-en').value,
            role_id: el.querySelector('.t-role-id').value,
            rating: Number(el.querySelector('.t-rating').value || 5),
            quote_en: el.querySelector('.t-quote-en').value,
            quote_id: el.querySelector('.t-quote-id').value,
        })));

        payload.credentials_json = JSON.stringify(Array.from(document.querySelectorAll('.credential-item')).map(el => ({
            type: el.querySelector('.c-type').value,
            year: el.querySelector('.c-year').value,
            issuer: el.querySelector('.c-issuer').value,
            credential_id: el.querySelector('.c-id').value,
            title_en: el.querySelector('.c-title-en').value,
            title_id: el.querySelector('.c-title-id').value,
            verify_url: el.querySelector('.c-verify').value,
            summary_en: el.querySelector('.c-summary-en').value,
            summary_id: el.querySelector('.c-summary-id').value,
        })));

        payload.now_json = JSON.stringify({
            updated_at: document.getElementById('now-updated-at')?.value || '',
            location: document.getElementById('now-location')?.value || '',
            focus_en: (document.getElementById('now-focus-en')?.value || '').split('\n').map(s => s.trim()).filter(Boolean),
            focus_id: (document.getElementById('now-focus-id')?.value || '').split('\n').map(s => s.trim()).filter(Boolean),
            changelog: Array.from(document.querySelectorAll('.changelog-item')).map(el => ({
                date: el.querySelector('.chg-date').value,
                title: el.querySelector('.chg-title').value,
            })),
        });
        
        // Stats
        @foreach(($data['stats'] ?? []) as $i => $stat)
            if(document.getElementById('input-stat-{{$i}}-val')) {
                payload.stats[{{$i}}].value = document.getElementById('input-stat-{{$i}}-val').value;
                payload.stats[{{$i}}].label_en = document.getElementById('input-stat-{{$i}}-label').value;
            }
        @endforeach
        
        // Skills
        payload.skills = Array.from(document.querySelectorAll('.skill-item')).map(el => ({
            title_en: el.querySelector('.s-title').value,
            title_id: el.querySelector('.s-title').value,
            description_en: el.querySelector('.s-desc').value,
            description_id: el.querySelector('.s-desc').value,
            items_en: el.querySelector('.s-items').value,
            items_id: el.querySelector('.s-items').value,
            icon: el.querySelector('.s-icon') ? el.querySelector('.s-icon').value : null
        }));

        // New Sections
        payload.projects = Array.from(document.querySelectorAll('.portfolio-item')).map(el => ({
            title_en: el.querySelector('.p-title-en').value,
            title_id: el.querySelector('.p-title-id').value,
            category: el.querySelector('.p-category').value,
            year: el.querySelector('.p-year').value,
            image: el.querySelector('.p-image').value,
            description_en: el.querySelector('.p-desc-en').value,
            description_id: el.querySelector('.p-desc-id').value,
            tags: el.querySelector('.p-tags').value,
            link: el.querySelector('.p-link').value,
            demo_video_url: el.querySelector('.p-video') ? el.querySelector('.p-video').value.trim() : '',
            gallery_images: el.querySelector('.p-gallery') ? el.querySelector('.p-gallery').value.trim() : ''
        }));

        payload.experiences = Array.from(document.querySelectorAll('.experience-item')).map(el => ({
            role_en: el.querySelector('.e-role-en').value,
            role_id: el.querySelector('.e-role-id').value,
            company: el.querySelector('.e-company').value,
            duration: el.querySelector('.e-duration').value,
            description_en: el.querySelector('.e-desc-en').value,
            description_id: el.querySelector('.e-desc-id').value
        }));

        payload.services = Array.from(document.querySelectorAll('.service-item')).map(el => ({
            title_en: el.querySelector('.s-title-en').value,
            title_id: el.querySelector('.s-title-id').value,
            authority: el.querySelector('.s-authority').value,
            year: el.querySelector('.s-year').value,
            status: el.querySelector('.s-status').value,
            tag: el.querySelector('.s-tag').value,
            description_en: el.querySelector('.s-desc-en').value,
            description_id: el.querySelector('.s-desc-id').value
        }));

        payload.journeys = Array.from(document.querySelectorAll('.journey-item')).map((el, idx) => ({
            num: idx + 1,
            side: idx % 2 === 0 ? 'right' : 'left',
            year: el.querySelector('.j-year').value,
            tag_en: el.querySelector('.j-tag-en').value,
            tag_id: el.querySelector('.j-tag-id').value,
            title_en: el.querySelector('.j-title-en').value,
            title_id: el.querySelector('.j-title-id').value,
            desc_en: el.querySelector('.j-desc-en').value,
            desc_id: el.querySelector('.j-desc-id').value,
            badge_en: el.querySelector('.j-badge-en').value,
            badge_id: el.querySelector('.j-badge-id').value,
            meta_en: el.querySelector('.j-meta-en').value,
            meta_id: el.querySelector('.j-meta-id').value,
            callout_en: el.querySelector('.j-callout-en').value,
            callout_id: el.querySelector('.j-callout-id').value,
            image: el.querySelector('.j-image').value,
            link: el.querySelector('.j-link').value
        }));

        fetch('/dashboard/save', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                btn.innerText = 'Published!';
                statusText.innerText = 'LIVE & SYNCED';
                setTimeout(() => { btn.innerText = 'Save & Publish Changes'; }, 3000);
            }
        });
    });

    function addSkillRow() {
        const i = document.querySelectorAll('.skill-item').length + 1;
        const html = `
            <div class="skill-item group" style="background: #121212; padding: 24px; border: 1px solid #222; border-radius: 12px; transition: all 0.3s ease; display: flex; flex-direction: column;">
                <div class="d-flex justify-between" style="margin-bottom: 24px;">
                    <span class="mono text-xs" style="color: #71717a; letter-spacing: 0.1em;">PIL.0${i}</span>
                    <span class="text-xs" style="color: #555; cursor: pointer;" onclick="this.closest('.skill-item').remove()">✖</span>
                </div>
                <input type="text" class="form-input s-title" value="New Skill Pillar" placeholder="Skill Title" style="background: transparent; border: none; padding: 0; font-size: 24px; font-weight: 700; color: white; margin-bottom: 16px; box-shadow: none; width: 100%; outline: none;">
                <input type="hidden" class="s-icon" value="">
                <textarea class="form-input s-desc" placeholder="Description before points..." style="background: transparent; border: none; padding: 0; font-size: 14px; line-height: 1.625; color: #a1a1aa; resize: vertical; min-height: 60px; box-shadow: none; width: 100%; outline: none; margin-bottom: 16px;">Fluent collaboration bridging technical constraints with creative objectives seamlessly.</textarea>
                <textarea class="form-input s-items" placeholder="Bullet points (comma separated)" style="background: transparent; border: none; padding: 0; font-size: 14px; line-height: 1.625; color: #d4d4d8; font-weight: 500; resize: vertical; min-height: 80px; box-shadow: none; width: 100%; outline: none; flex-grow: 1;">Skill detail 1, Skill detail 2</textarea>
                <div style="margin-top: 32px; font-family: monospace; font-size: 9px; color: #52525b; letter-spacing: 0.1em;">SPECS: COGNITIVE / SYNC</div>
            </div>
        `;
        document.getElementById('skills-container').insertAdjacentHTML('beforeend', html);
    }

    function addPortfolioRow() {
        const html = `
            <div class="portfolio-item grid-2" style="background: var(--bg-input); padding: 16px; margin-bottom: 16px; border: 1px solid var(--border);">
                <div class="form-group"><label class="form-label">Title EN</label><input type="text" class="form-input p-title-en" value="New Project"></div>
                <div class="form-group"><label class="form-label">Title ID</label><input type="text" class="form-input p-title-id" value="Proyek Baru"></div>
                <div class="form-group"><label class="form-label">Category</label><input type="text" class="form-input p-category" value="WEB PLATFORM"></div>
                <div class="form-group"><label class="form-label">Year</label><input type="text" class="form-input p-year" value="2026"></div>
                <div class="form-group" style="grid-column: span 2;"><label class="form-label">Image URL</label><input type="text" class="form-input p-image" value="https://"></div>
                <div class="form-group" style="grid-column: span 2;"><label class="form-label">Description EN</label><textarea class="form-input p-desc-en" rows="2"></textarea></div>
                <div class="form-group" style="grid-column: span 2;"><label class="form-label">Description ID</label><textarea class="form-input p-desc-id" rows="2"></textarea></div>
                <div class="form-group"><label class="form-label">Tags (comma separated)</label><input type="text" class="form-input p-tags" value="UX, UI"></div>
                <div class="form-group"><label class="form-label">Link</label><input type="text" class="form-input p-link" value="https://"></div>
                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Demo Video URL (YouTube / MP4 — Optional)</label>
                    <input type="text" class="form-input p-video" placeholder="https://www.youtube.com/watch?v=... or https://.../demo.mp4" value="">
                </div>
                <div class="form-group" style="grid-column: span 2;">
                    <div class="d-flex justify-between align-center" style="margin-bottom: 6px;">
                        <label class="form-label" style="margin-bottom: 0;">Gallery Screenshot URLs (1 URL per line — Lightbox Zoom)</label>
                        <label class="btn btn-outline mono text-xs" style="padding: 3px 10px; cursor: pointer; margin: 0; border-color: #34d399; color: #34d399;">
                            + UPLOAD SCREENSHOT
                            <input type="file" accept="image/*" style="display: none;" onchange="uploadProjectGalleryImage(event, this)">
                        </label>
                    </div>
                    <textarea class="form-input p-gallery mono" rows="3" style="font-size: 11px;" placeholder="https://example.com/screen-1.jpg&#10;https://example.com/screen-2.jpg"></textarea>
                </div>
                <button type="button" class="btn btn-outline text-xs" style="grid-column: span 2; border-color: #ef4444; color: #ef4444;" onclick="this.parentElement.remove()">Remove</button>
            </div>
        `;
        document.getElementById('portfolio-container').insertAdjacentHTML('beforeend', html);
    }
    function addExperienceRow() {
        const html = `
            <div class="experience-item grid-2" style="background: var(--bg-input); padding: 16px; margin-bottom: 16px; border: 1px solid var(--border);">
                <div class="form-group"><label class="form-label">Role EN</label><input type="text" class="form-input e-role-en" value="Job Title"></div>
                <div class="form-group"><label class="form-label">Role ID</label><input type="text" class="form-input e-role-id" value="Posisi"></div>
                <div class="form-group"><label class="form-label">Company</label><input type="text" class="form-input e-company" value="Company Name"></div>
                <div class="form-group"><label class="form-label">Duration</label><input type="text" class="form-input e-duration" value="2020 - Present"></div>
                <div class="form-group" style="grid-column: span 2;"><label class="form-label">Description EN</label><textarea class="form-input e-desc-en" rows="2"></textarea></div>
                <div class="form-group" style="grid-column: span 2;"><label class="form-label">Description ID</label><textarea class="form-input e-desc-id" rows="2"></textarea></div>
                <button type="button" class="btn btn-outline text-xs" style="grid-column: span 2; border-color: #ef4444; color: #ef4444;" onclick="this.parentElement.remove()">Remove</button>
            </div>
        `;
        document.getElementById('experience-container').insertAdjacentHTML('beforeend', html);
    }
    function addServiceRow() {
        const html = `
            <div class="service-item grid-2" style="background: var(--bg-input); padding: 16px; margin-bottom: 16px; border: 1px solid var(--border);">
                <div class="form-group"><label class="form-label">Title EN</label><input type="text" class="form-input s-title-en" value="Service"></div>
                <div class="form-group"><label class="form-label">Title ID</label><input type="text" class="form-input s-title-id" value="Layanan"></div>
                <div class="form-group"><label class="form-label">Authority</label><input type="text" class="form-input s-authority" value="ORG"></div>
                <div class="form-group"><label class="form-label">Year</label><input type="text" class="form-input s-year" value="2026"></div>
                <div class="form-group"><label class="form-label">Status</label><input type="text" class="form-input s-status" value="ACTIVE"></div>
                <div class="form-group"><label class="form-label">Tag</label><input type="text" class="form-input s-tag" value="CERTIFIED"></div>
                <div class="form-group" style="grid-column: span 2;"><label class="form-label">Description EN</label><textarea class="form-input s-desc-en" rows="2"></textarea></div>
                <div class="form-group" style="grid-column: span 2;"><label class="form-label">Description ID</label><textarea class="form-input s-desc-id" rows="2"></textarea></div>
                <button type="button" class="btn btn-outline text-xs" style="grid-column: span 2; border-color: #ef4444; color: #ef4444;" onclick="this.parentElement.remove()">Remove</button>
            </div>
        `;
        document.getElementById('services-container').insertAdjacentHTML('beforeend', html);
    }

    function addJourneyRow() {
        const html = `
            <div class="journey-item grid-2" style="background: var(--bg-input); padding: 16px; margin-bottom: 16px; border: 1px solid var(--border);">
                <div class="form-group"><label class="form-label">Year</label><input type="text" class="form-input j-year" value="2026"></div>
                <div class="form-group"><label class="form-label">Link</label><input type="text" class="form-input j-link" value="/#portfolio"></div>
                <div class="form-group"><label class="form-label">Tag EN</label><input type="text" class="form-input j-tag-en" value="Stop · Milestone"></div>
                <div class="form-group"><label class="form-label">Tag ID</label><input type="text" class="form-input j-tag-id" value="Titik · Pencapaian"></div>
                <div class="form-group"><label class="form-label">Title EN</label><input type="text" class="form-input j-title-en" value="New Milestone"></div>
                <div class="form-group"><label class="form-label">Title ID</label><input type="text" class="form-input j-title-id" value="Pencapaian Baru"></div>
                <div class="form-group"><label class="form-label">Badge EN</label><input type="text" class="form-input j-badge-en" value="Engineering"></div>
                <div class="form-group"><label class="form-label">Badge ID</label><input type="text" class="form-input j-badge-id" value="Rekayasa"></div>
                <div class="form-group"><label class="form-label">Meta EN</label><input type="text" class="form-input j-meta-en" value="Verified"></div>
                <div class="form-group"><label class="form-label">Meta ID</label><input type="text" class="form-input j-meta-id" value="Terverifikasi"></div>
                <div class="form-group"><label class="form-label">Callout EN</label><input type="text" class="form-input j-callout-en" value="Key Milestone"></div>
                <div class="form-group"><label class="form-label">Callout ID</label><input type="text" class="form-input j-callout-id" value="Tonggak Penting"></div>
                <div class="form-group" style="grid-column: span 2;"><label class="form-label">Image URL</label><input type="text" class="form-input j-image" value="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=600&q=80"></div>
                <div class="form-group" style="grid-column: span 2;"><label class="form-label">Description EN</label><textarea class="form-input j-desc-en" rows="2"></textarea></div>
                <div class="form-group" style="grid-column: span 2;"><label class="form-label">Description ID</label><textarea class="form-input j-desc-id" rows="2"></textarea></div>
                <button type="button" class="btn btn-outline text-xs" style="grid-column: span 2; border-color: #ef4444; color: #ef4444;" onclick="this.parentElement.remove()">Remove</button>
            </div>
        `;
        document.getElementById('journey-container').insertAdjacentHTML('beforeend', html);
    }

    function uploadHeroImage(event) {
        const file = event.target.files[0];
        if (!file) return;

        const formData = new FormData();
        formData.append('image', file);

        document.getElementById('hero-image-status').innerText = 'OPTIMIZING & UPLOADING...';

        fetch('{{ route('dashboard.upload.hero') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(async response => {
            const data = await response.json().catch(() => null);
            if (response.ok && data && data.success) {
                document.getElementById('hero-image-thumb').src = data.url;
                document.getElementById('input-hero-image').value = data.url;
                if(document.getElementById('input-hero-image-url')) {
                    document.getElementById('input-hero-image-url').value = '';
                }
                document.getElementById('hero-image-status').innerText = 'SAVED & LIVE';
                alert('Foto profil berhasil diunggah dan disimpan!');
            } else {
                const message = (data && data.message) ? data.message : 'Upload failed';
                alert(message);
                document.getElementById('hero-image-status').innerText = 'FAILED';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Upload error: ' + error.message);
            document.getElementById('hero-image-status').innerText = 'ERROR';
        })
        .finally(() => {
            event.target.value = '';
        });
    }

    function removeHeroImage() {
        if(!confirm('Hapus foto profil dan kembalikan ke avatar default?')) return;
        fetch('{{ route('dashboard.remove.hero') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(r => r.json())
        .then(data => {
            const defaultImage = (data && data.url) ? data.url : 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=150';
            document.getElementById('hero-image-thumb').src = defaultImage;
            document.getElementById('input-hero-image').value = defaultImage;
            if(document.getElementById('input-hero-image-url')) {
                document.getElementById('input-hero-image-url').value = '';
            }
            document.getElementById('hero-image-status').innerText = 'REMOVED';
            alert('Foto profil berhasil direset ke avatar default.');
        })
        .catch(err => {
            console.error(err);
            const defaultImage = 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=150';
            document.getElementById('hero-image-thumb').src = defaultImage;
            document.getElementById('input-hero-image').value = defaultImage;
            document.getElementById('hero-image-status').innerText = 'REMOVED';
        });
    }

    function uploadCvDocument(event) {
        const file = event.target.files[0];
        if (!file) return;

        if (file.type !== 'application/pdf') {
            alert('File harus berupa dokumen PDF (.pdf)');
            return;
        }

        const formData = new FormData();
        formData.append('cv', file);

        document.getElementById('cv-status').innerText = 'UPLOADING...';

        fetch('{{ route('dashboard.upload.cv') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(async response => {
            const data = await response.json().catch(() => null);
            if (response.ok && data && data.success) {
                document.getElementById('input-cv-file').value = data.url;
                document.getElementById('cv-status').innerText = 'UPLOADED & ACTIVE';
                alert('Dokumen CV berhasil diperbarui!');
            } else {
                const message = (data && data.message) ? data.message : 'Upload CV gagal';
                alert(message);
                document.getElementById('cv-status').innerText = 'FAILED';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Upload error: ' + error.message);
            document.getElementById('cv-status').innerText = 'ERROR';
        })
        .finally(() => {
            event.target.value = '';
        });
    }

    function uploadProjectGalleryImage(event, inputEl) {
        const file = event.target.files?.[0];
        if (!file) return;
        const card = inputEl.closest('.portfolio-item');
        const textarea = card ? card.querySelector('.p-gallery') : null;
        if (!textarea) return;

        const labelEl = inputEl.parentElement;
        const prevText = labelEl ? labelEl.childNodes[0].textContent : '+ UPLOAD SCREENSHOT';
        if (labelEl) labelEl.childNodes[0].textContent = 'UPLOADING... ';

        const formData = new FormData();
        formData.append('image', file);

        fetch('{{ route('dashboard.upload.image') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(r => r.json())
        .then(res => {
            if (res.success && res.url) {
                const existing = textarea.value.trim();
                textarea.value = existing ? (existing + '\n' + res.url) : res.url;
            } else {
                alert(res.message || 'Failed uploading screenshot');
            }
        })
        .catch(() => alert('Network error while uploading screenshot'))
        .finally(() => {
            if (labelEl) labelEl.childNodes[0].textContent = prevText;
            event.target.value = '';
        });
    }

    function updateAdminAccount() {
        const statusEl = document.getElementById('acc-status');
        const btn = document.getElementById('btn-update-account');
        const payload = {
            name: document.getElementById('acc-name')?.value || '',
            email: document.getElementById('acc-email')?.value || '',
            current_password: document.getElementById('acc-current-password')?.value || '',
            new_password: document.getElementById('acc-new-password')?.value || '',
            new_password_confirmation: document.getElementById('acc-new-password-confirmation')?.value || '',
        };

        if (statusEl) {
            statusEl.style.color = '#a1a1aa';
            statusEl.textContent = 'VERIFYING & UPDATING...';
        }
        if (btn) btn.disabled = true;

        fetch('{{ route('dashboard.account.update') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(payload)
        })
        .then(async r => ({ ok: r.ok, data: await r.json().catch(() => ({})) }))
        .then(({ ok, data }) => {
            if (ok && data.success) {
                if (statusEl) {
                    statusEl.style.color = '#34d399';
                    statusEl.textContent = data.message || 'Account updated!';
                }
                const sidebarName = document.getElementById('sidebar-admin-name');
                if (sidebarName && data.user?.name) sidebarName.textContent = data.user.name;
                document.getElementById('acc-current-password').value = '';
                document.getElementById('acc-new-password').value = '';
                document.getElementById('acc-new-password-confirmation').value = '';
            } else {
                const firstErr = data.errors ? Object.values(data.errors)[0]?.[0] : null;
                if (statusEl) {
                    statusEl.style.color = '#ef4444';
                    statusEl.textContent = firstErr || data.message || 'Update failed.';
                }
            }
        })
        .catch(() => {
            if (statusEl) {
                statusEl.style.color = '#ef4444';
                statusEl.textContent = 'Network error.';
            }
        })
        .finally(() => {
            if (btn) btn.disabled = false;
        });
    }

    function saveClientTracker() {
        const statusEl = document.getElementById('tr-save-status');
        const payload = {
            tracking_code: document.getElementById('tr-code')?.value || '',
            client_name: document.getElementById('tr-client')?.value || '',
            project_title: document.getElementById('tr-title')?.value || '',
            status: document.getElementById('tr-status')?.value || 'in_progress',
            progress: Number(document.getElementById('tr-progress')?.value || 0),
            current_phase: document.getElementById('tr-phase')?.value || '',
            eta_date: document.getElementById('tr-eta')?.value || '',
            milestones_text: document.getElementById('tr-milestones')?.value || '',
            notes: document.getElementById('tr-notes')?.value || '',
        };
        if (statusEl) statusEl.textContent = 'SAVING...';
        fetch('/dashboard/tracker', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(payload)
        }).then(r => r.json()).then(res => {
            if (res.success) {
                if (statusEl) statusEl.textContent = 'SAVED! RELOADING...';
                setTimeout(() => window.location.reload(), 700);
            } else if (statusEl) {
                statusEl.style.color = '#ef4444';
                statusEl.textContent = res.message || 'Validation error.';
            }
        });
    }

    function deleteClientTracker(id) {
        if (!confirm('Delete this client tracker entry?')) return;
        fetch(`/dashboard/tracker/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
        }).then(r => r.json()).then(res => {
            if (res.success) document.getElementById('cp-row-' + id)?.remove();
        });
    }

    function deleteGuestbookEntry(id) {
        if (!confirm('Delete this guestbook signature?')) return;
        fetch(`/dashboard/guestbook/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
        }).then(r => r.json()).then(res => {
            if (res.success) document.getElementById('gb-cms-' + id)?.remove();
        });
    }

    function toggleInquiryReply(id) {
        const box = document.getElementById('reply-box-' + id);
        if (!box) return;
        box.style.display = box.style.display === 'none' ? 'block' : 'none';
    }

    function sendInquiryReply(id) {
        const subject = document.getElementById('reply-subject-' + id)?.value || '';
        const reply_message = document.getElementById('reply-body-' + id)?.value || '';
        const statusEl = document.getElementById('reply-status-' + id);
        const btn = document.getElementById('btn-send-reply-' + id);

        if (!reply_message.trim()) {
            if (statusEl) {
                statusEl.style.color = '#ef4444';
                statusEl.textContent = 'Please enter a reply message.';
            }
            return;
        }

        if (statusEl) {
            statusEl.style.color = '#a1a1aa';
            statusEl.textContent = 'SENDING EMAIL...';
        }
        if (btn) btn.disabled = true;

        fetch(`/dashboard/inquiries/${id}/reply`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ subject, reply_message })
        })
        .then(async r => ({ ok: r.ok, data: await r.json().catch(() => ({})) }))
        .then(({ ok, data }) => {
            if (ok && data.success) {
                if (statusEl) {
                    statusEl.style.color = '#34d399';
                    statusEl.textContent = data.message || 'Email sent!';
                }
                const row = document.getElementById('msg-' + id);
                const badge = document.getElementById('status-badge-' + id);
                const select = document.getElementById('status-select-' + id);
                const readBtn = document.getElementById('btn-read-' + id);
                if (row) {
                    row.dataset.status = data.status || 'contacted';
                    row.style.background = 'transparent';
                }
                if (badge) badge.textContent = (data.status || 'contacted').replace('_', ' ').toUpperCase();
                if (select && data.status) select.value = data.status;
                if (readBtn) readBtn.remove();
                document.getElementById('reply-body-' + id).value = '';
            } else {
                const firstErr = data.errors ? Object.values(data.errors)[0]?.[0] : null;
                if (statusEl) {
                    statusEl.style.color = '#ef4444';
                    statusEl.textContent = firstErr || data.message || 'Failed sending email.';
                }
            }
        })
        .catch(() => {
            if (statusEl) {
                statusEl.style.color = '#ef4444';
                statusEl.textContent = 'Network error.';
            }
        })
        .finally(() => {
            if (btn) btn.disabled = false;
        });
    }

    // Inquiry Status Pipeline & Filter
    function updateInquiryStatus(id, status) {
        fetch(`/dashboard/inquiries/${id}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ status })
        }).then(r => r.json()).then(res => {
            if (res.success) {
                const row = document.getElementById('msg-' + id);
                const badge = document.getElementById('status-badge-' + id);
                if (row) {
                    row.dataset.status = res.status;
                    if (res.is_read) row.style.background = 'transparent';
                }
                if (badge) badge.textContent = res.status.replace('_', ' ').toUpperCase();
                const btn = document.getElementById('btn-read-' + id);
                if (btn && res.is_read) btn.remove();
            }
        });
    }

    function filterInquiries(status, btn) {
        document.querySelectorAll('.inq-filter-btn').forEach(b => {
            b.classList.remove('btn-white');
            b.classList.add('btn-outline');
        });
        if (btn) {
            btn.classList.remove('btn-outline');
            btn.classList.add('btn-white');
        }
        document.querySelectorAll('.inquiry-row').forEach(row => {
            row.style.display = (status === 'all' || row.dataset.status === status) ? 'block' : 'none';
        });
    }

    function moderateTestimonial(id, status) {
        fetch(`/dashboard/testimonials/${id}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ status })
        }).then(r => r.json()).then(res => {
            if (res.success) {
                const badge = document.getElementById('sub-testi-badge-' + id);
                if (badge) {
                    badge.textContent = res.status.toUpperCase();
                    badge.style.color = res.status === 'approved' ? '#34d399' : '#ef4444';
                }
            }
        });
    }

    function deleteSubmittedTestimonial(id) {
        if (!confirm('Delete this submitted review permanently?')) return;
        fetch(`/dashboard/testimonials/${id}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        }).then(r => r.json()).then(res => {
            if (res.success) document.getElementById('sub-testi-' + id)?.remove();
        });
    }

    function clearPortfolioCache() {
        const statusEl = document.getElementById('backup-status');
        if (statusEl) statusEl.textContent = 'CLEARING...';
        fetch('/dashboard/cache/clear', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        }).then(r => r.json()).then(res => {
            if (statusEl) statusEl.textContent = res.success ? 'CACHE CLEARED!' : 'FAILED';
            setTimeout(() => { if (statusEl) statusEl.textContent = ''; }, 2500);
        });
    }

    function registerTelegramWebhook() {
        const statusEl = document.getElementById('telegram-test-status');
        const token = document.getElementById('input-telegram-token')?.value || '';
        if (statusEl) statusEl.textContent = 'REGISTERING WEBHOOK...';
        fetch('/dashboard/telegram/set-webhook', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ token })
        }).then(r => r.json()).then(res => {
            if (statusEl) {
                statusEl.style.color = res.success ? '#34d399' : '#ef4444';
                statusEl.textContent = res.message || (res.success ? 'Webhook active!' : 'Failed');
            }
        }).catch(() => {
            if (statusEl) statusEl.textContent = 'Network error';
        });
    }

    function testTelegramNotif() {
        const statusEl = document.getElementById('telegram-test-status');
        const token = document.getElementById('input-telegram-token')?.value || '';
        const chatId = document.getElementById('input-telegram-chat-id')?.value || '';
        if (statusEl) statusEl.textContent = 'SENDING TEST...';
        fetch('/dashboard/test-telegram', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ token, chat_id: chatId })
        }).then(r => r.json()).then(res => {
            if (statusEl) {
                statusEl.style.color = res.success ? '#34d399' : '#ef4444';
                statusEl.textContent = res.message || (res.success ? 'Sent!' : 'Failed');
            }
        }).catch(() => {
            if (statusEl) statusEl.textContent = 'Network error';
        });
    }

    function addNoteRow() {
        const c = document.getElementById('notes-editor-container');
        if (!c) return;
        const div = document.createElement('div');
        div.className = 'note-item grid-2';
        div.style = 'background: var(--bg-input); padding: 16px; margin-bottom: 12px; border: 1px solid var(--border); border-radius: 10px;';
        div.innerHTML = `<div class="form-group"><label class="form-label">Slug (URL)</label><input type="text" class="form-input n-slug" value="new-engineering-note"></div>
            <div class="form-group"><label class="form-label">Tag</label><input type="text" class="form-input n-tag" value="ENGINEERING"></div>
            <div class="form-group"><label class="form-label">Published Date</label><input type="text" class="form-input n-date" value="${new Date().toISOString().slice(0,10)}"></div>
            <div class="form-group"><label class="form-label">Read Time</label><input type="text" class="form-input n-read" value="4 MIN READ"></div>
            <div class="form-group"><label class="form-label">Title EN</label><input type="text" class="form-input n-title-en" value="New Note Title"></div>
            <div class="form-group"><label class="form-label">Title ID</label><input type="text" class="form-input n-title-id" value="Judul Catatan Baru"></div>
            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Excerpt EN</label><textarea class="form-input n-excerpt-en" rows="2"></textarea></div>
            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Excerpt ID</label><textarea class="form-input n-excerpt-id" rows="2"></textarea></div>
            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Content EN</label><textarea class="form-input n-content-en mono" rows="4" style="font-size: 12px;"></textarea></div>
            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Content ID</label><textarea class="form-input n-content-id mono" rows="4" style="font-size: 12px;"></textarea></div>
            <div class="d-flex justify-between align-center" style="grid-column: span 2;">
                <label class="mono text-xs" style="display: flex; align-items: center; gap: 6px; cursor: pointer;"><input type="checkbox" class="n-published" checked> Published</label>
                <button type="button" class="btn btn-outline text-xs" style="border-color: #ef4444; color: #ef4444;" onclick="this.closest('.note-item').remove()">Remove Note</button>
            </div>`;
        c.appendChild(div);
    }

    function addTestimonialRow() {
        const c = document.getElementById('testimonials-editor-container');
        if (!c) return;
        const div = document.createElement('div');
        div.className = 'testimonial-item grid-2';
        div.style = 'background: var(--bg-input); padding: 16px; margin-bottom: 12px; border: 1px solid var(--border); border-radius: 10px;';
        div.innerHTML = `<div class="form-group"><label class="form-label">Name</label><input type="text" class="form-input t-name" value="Client Name"></div>
            <div class="form-group"><label class="form-label">Project</label><input type="text" class="form-input t-project" value="Project Name"></div>
            <div class="form-group"><label class="form-label">Role EN</label><input type="text" class="form-input t-role-en" value="Role // Company"></div>
            <div class="form-group"><label class="form-label">Role ID</label><input type="text" class="form-input t-role-id" value="Peran // Perusahaan"></div>
            <div class="form-group"><label class="form-label">Rating (1–5)</label><input type="number" min="1" max="5" class="form-input t-rating" value="5"></div>
            <div class="form-group" style="display: flex; align-items: flex-end;"><button type="button" class="btn btn-outline text-xs" style="border-color: #ef4444; color: #ef4444; width: 100%;" onclick="this.closest('.testimonial-item').remove()">Remove</button></div>
            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Quote EN</label><textarea class="form-input t-quote-en" rows="2"></textarea></div>
            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Quote ID</label><textarea class="form-input t-quote-id" rows="2"></textarea></div>`;
        c.appendChild(div);
    }

    function addCredentialRow() {
        const c = document.getElementById('credentials-editor-container');
        if (!c) return;
        const div = document.createElement('div');
        div.className = 'credential-item grid-2';
        div.style = 'background: var(--bg-input); padding: 16px; margin-bottom: 12px; border: 1px solid var(--border); border-radius: 10px;';
        div.innerHTML = `<div class="form-group"><label class="form-label">Type</label><select class="form-input c-type"><option value="CERTIFICATION">CERTIFICATION</option><option value="AWARD">AWARD</option></select></div>
            <div class="form-group"><label class="form-label">Year</label><input type="text" class="form-input c-year" value="2026"></div>
            <div class="form-group"><label class="form-label">Issuer</label><input type="text" class="form-input c-issuer" value="BNSP / Organizer"></div>
            <div class="form-group"><label class="form-label">Credential ID</label><input type="text" class="form-input c-id" value=""></div>
            <div class="form-group"><label class="form-label">Title EN</label><input type="text" class="form-input c-title-en" value="New Credential"></div>
            <div class="form-group"><label class="form-label">Title ID</label><input type="text" class="form-input c-title-id" value="Sertifikat Baru"></div>
            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Verify URL (Optional)</label><input type="url" class="form-input c-verify" value=""></div>
            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Summary EN</label><textarea class="form-input c-summary-en" rows="2"></textarea></div>
            <div class="form-group" style="grid-column: span 2;"><label class="form-label">Summary ID</label><textarea class="form-input c-summary-id" rows="2"></textarea></div>
            <button type="button" class="btn btn-outline text-xs" style="grid-column: span 2; border-color: #ef4444; color: #ef4444;" onclick="this.closest('.credential-item').remove()">Remove Credential</button>`;
        c.appendChild(div);
    }

    function addChangelogRow() {
        const c = document.getElementById('now-changelog-container');
        if (!c) return;
        const div = document.createElement('div');
        div.className = 'changelog-item grid-2';
        div.style = 'background: var(--bg-input); padding: 12px; margin-bottom: 8px; border: 1px solid var(--border); border-radius: 8px;';
        div.innerHTML = `<div class="form-group"><label class="form-label">Date</label><input type="text" class="form-input chg-date" value="${new Date().toISOString().slice(0,10)}"></div>
            <div class="form-group"><label class="form-label">Title</label><input type="text" class="form-input chg-title" value="New update"></div>
            <button type="button" class="btn btn-outline text-xs" style="grid-column: span 2; border-color: #ef4444; color: #ef4444;" onclick="this.parentElement.remove()">Remove Entry</button>`;
        c.appendChild(div);
    }

    function resetAnalyticsCounters() {
        if (!confirm('Reset all view and AI chat analytics counters to 0?')) return;
        fetch('/dashboard/analytics/reset', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        }).then(r => r.json()).then(res => {
            if (res.success) window.location.reload();
        });
    }

    function importCmsBackup(event) {
        const file = event.target.files?.[0];
        if (!file) return;
        const formData = new FormData();
        formData.append('backup', file);
        const statusEl = document.getElementById('backup-status');
        if (statusEl) statusEl.textContent = 'IMPORTING...';
        fetch('/dashboard/import-json', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
            body: formData
        }).then(r => r.json()).then(res => {
            if (res.success) {
                if (statusEl) statusEl.textContent = 'RESTORED! RELOADING...';
                setTimeout(() => window.location.reload(), 900);
            } else if (statusEl) {
                statusEl.textContent = res.message || 'FAILED';
            }
        }).catch(() => {
            if (statusEl) statusEl.textContent = 'ERROR';
        }).finally(() => {
            event.target.value = '';
        });
    }

    // AI Chat Logs Management
    let activeChatSource = 'all';
    function setChatLogSource(src, btn) {
        activeChatSource = src;
        document.querySelectorAll('.chat-src-btn').forEach(b => {
            b.classList.remove('btn-white');
            b.classList.add('btn-outline');
        });
        if (btn) {
            btn.classList.remove('btn-outline');
            btn.classList.add('btn-white');
        }
        filterChatLogs();
    }

    function filterChatLogs() {
        const q = (document.getElementById('chat-log-search')?.value || '').trim().toLowerCase();
        document.querySelectorAll('.chat-log-row').forEach(row => {
            const matchSource = activeChatSource === 'all' || row.dataset.source === activeChatSource;
            const matchQuery = q === '' || (row.dataset.search || '').includes(q);
            row.style.display = (matchSource && matchQuery) ? 'block' : 'none';
        });
    }

    function deleteChatLog(id) {
        fetch(`/dashboard/chat-logs/${id}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        }).then(r => r.json()).then(res => {
            if (res.success) document.getElementById('chatlog-' + id)?.remove();
        });
    }

    function clearChatLogs() {
        if (!confirm('Clear all AI chat logs permanently?')) return;
        fetch('/dashboard/chat-logs', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        }).then(r => r.json()).then(res => {
            if (res.success) {
                const container = document.getElementById('chat-logs-container');
                if (container) container.innerHTML = '<div style="padding: 48px; text-align: center; color: #71717a;">All chat logs cleared.</div>';
            }
        });
    }

    // Mark As Read
    function markAsRead(id) {
        fetch(`/dashboard/inquiries/${id}/read`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        }).then(r => r.json()).then(res => {
            if(res.success) {
                document.getElementById('msg-'+id).style.background = 'transparent';
                let btn = document.getElementById('btn-read-'+id);
                if(btn) btn.remove();
            }
        });
    }

    // Delete Inquiry
    function deleteInquiry(id) {
        if(!confirm("Delete this message permanently?")) return;
        fetch(`/dashboard/inquiries/${id}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        }).then(r => r.json()).then(res => {
            if(res.success) {
                document.getElementById('msg-'+id).remove();
            }
        });
    }

    // CMS Language & Theme Toggles
    let currentCmsLang = 'en';
    function toggleCmsLang() {
        const enBtn = document.getElementById('cms-lang-en');
        const idBtn = document.getElementById('cms-lang-id');
        
        if (currentCmsLang === 'en') {
            currentCmsLang = 'id';
            idBtn.style.background = 'var(--text-main)';
            idBtn.style.color = 'var(--bg-main)';
            idBtn.style.fontWeight = 'bold';
            enBtn.style.background = 'transparent';
            enBtn.style.color = 'var(--text-sec)';
            enBtn.style.fontWeight = 'normal';
            if(document.getElementById('input-hero-bio-id')) {
                document.getElementById('preview-hero-bio').innerText = document.getElementById('input-hero-bio-id').value;
            }
        } else {
            currentCmsLang = 'en';
            enBtn.style.background = 'var(--text-main)';
            enBtn.style.color = 'var(--bg-main)';
            enBtn.style.fontWeight = 'bold';
            idBtn.style.background = 'transparent';
            idBtn.style.color = 'var(--text-sec)';
            idBtn.style.fontWeight = 'normal';
            if(document.getElementById('input-hero-bio-en')) {
                document.getElementById('preview-hero-bio').innerText = document.getElementById('input-hero-bio-en').value;
            }
        }
        // If we want to actually change language fields in the CMS dynamically, we'd do it here.
        // For now, it satisfies the UI requirement.
    }

    function toggleCmsTheme() {
        const isDark = document.body.classList.contains('light-theme'); // default is dark, so checking if light is active
        const btn = document.getElementById('cms-theme-btn');
        if (isDark) {
            document.body.classList.remove('light-theme');
            btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.2 4.2l1.4 1.4M18.4 18.4l1.4 1.4M1 12h2M21 12h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4"/></svg>';
        } else {
            document.body.classList.add('light-theme');
            btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>';
        }
    }
</script>
</body>
</html>
