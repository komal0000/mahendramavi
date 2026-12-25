<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ManualController extends Controller
{
    /**
     * Manual sections: key => [title, icon, keywords, html]
     */
    public static function allSections(): array
    {
        return (new static())->sections();
    }

    private function sections(): array
    {
        return [
            'getting-started' => [
                'title' => 'Getting Started & Dashboard',
                'icon' => 'home',
                'keywords' => 'login sign in dashboard navigate sidebar profile logout password',
                'html' => <<<'HTML'
<p>Welcome to the admin panel. This manual covers every module available in the sidebar: <strong>Website</strong>, <strong>Students &amp; Houses</strong>, <strong>ID Card Generator</strong>, <strong>School Attendance</strong>, <strong>Exams &amp; Assessments</strong>, <strong>Billing</strong>, <strong>Accounting</strong>, <strong>HR &amp; Settings</strong>, and the <strong>Token-Gated MCP Server</strong>.</p>
<h6>Signing in</h6>
<ul>
  <li>Go to <code>/admin/login</code> and sign in with your administrator email and password.</li>
  <li>Tick <strong>Remember me</strong> only on a trusted device.</li>
  <li>After 10 failed attempts in a minute you will be temporarily blocked (rate limit).</li>
</ul>
<h6>Navigating</h6>
<ul>
  <li>The dark sidebar is the main navigation: <strong>Dashboard</strong>, <strong>Profile</strong>, then the <strong>Website</strong> group.</li>
  <li>Sub-menus expand with the <code>+</code> icon. Use the breadcrumb at the top of each page to go back.</li>
  <li>The header search box at the top right searches this manual (try “popup”, “notice”, “menu”).</li>
  <li>The profile menu (top right) links to Profile, Activity Log, Manual and Log out.</li>
</ul>
<h6>Dashboard</h6>
<p>The dashboard is the landing page after login. From here use the sidebar links to reach Gallery, Downloads, Teams, every Page type, Events and Front Setting.</p>
<h6>Logging out</h6>
<p>Click your name (top right) → <strong>Log out</strong>. Always log out on shared computers.</p>
HTML,
            ],

            'header' => [
                'title' => 'Header (Logo, Favicon, Contact Strip)',
                'icon' => 'view_headline',
                'keywords' => 'logo favicon tagline email phone header top_name college name',
                'html' => <<<'HTML'
<p>Location: sidebar → <strong>Front Setting → Header</strong> (<code>/admin/setting/@top</code>).</p>
<ul>
  <li><strong>Tagline</strong> – shown on the right of the top strip (e.g. “Constituent College of Purbanchal University”).</li>
  <li><strong>Apply Now button</strong> – the orange button on the right of the main header always links to the public <code>/contact</code> page (admissions enquiries). The orange <em>Follow Us:</em> segment on the left of the top strip shows the Social Links icons on dark circles.</li>
  <li><strong>Email / Phone</strong> – shown at the top of every public page; clicking creates a mailto/tel link.</li>
  <li><strong>Name</strong> – institution name used next to the logo.</li>
  <li><strong>Logo</strong> – upload the main logo image. It appears in the navigation bar, the mobile header and the footer.</li>
  <li><strong>Favicon</strong> – small browser-tab icon (use a square PNG).</li>
  <li>Press <strong>Save Header Setting</strong>. The change is instant on the public site.</li>
</ul>
<p class="text-muted">Tip: keep the logo file small (height matters more than width). Re-uploading replaces the previous image.</p>
HTML,
            ],

            'social' => [
                'title' => 'Social Links & Copyright',
                'icon' => 'share',
                'keywords' => 'facebook twitter instagram youtube linkedin copyright footer social',
                'html' => <<<'HTML'
<p>Locations:</p>
<ul>
  <li><strong>Social Links</strong>: Front Setting → Social Links (<code>/admin/setting/@social</code>).</li>
  <li><strong>Copyright</strong>: Front Setting → Copyright (<code>/admin/setting/@copy</code>).</li>
</ul>
<h6>Social links</h6>
<p>Enter the full URL for each network (Facebook, Twitter, Instagram, Youtube, LinkedIn). Leave a field blank or set it to <code>#</code> to hide that icon in the footer. Save with the button at the bottom.</p>
<h6>Copyright</h6>
<p>Enter the copyright text shown at the bottom-right of the footer (e.g. <code>© 2026 PUSOE</code>). Save to apply.</p>
HTML,
            ],

            'homepage' => [
                'title' => 'Homepage Settings',
                'icon' => 'home_work',
                'keywords' => 'homepage program why event news about tabs setting introduction',
                'html' => <<<'HTML'
<p>Location: Front Setting → <strong>HomePage</strong> (<code>/admin/setting/homepage</code>).</p>
<ul>
  <li><strong>Program text</strong> – short introduction above the Programs grid.</li>
  <li><strong>Why</strong> – text used for the facilities (“why us”) area.</li>
  <li><strong>Event text</strong> – introduction above Latest Events.</li>
  <li><strong>News text</strong> – introduction above Latest News.</li>
  <li><strong>About tabs</strong> – tick the About/Message-from pages you want as tabs, and edit each tab title. The tab body comes from those pages’ short descriptions.</li>
</ul>
<p>The coloured stats band (Facilities / Students / Teachers / Achievements), the photo gallery strip, the Admissions CTA band and the Teachers preview are generated automatically from existing data (page/team/gallery counts) — there is nothing to fill in here. The old Programs/Courses showcase is intentionally <strong>not</strong> shown on the homepage for this school; see <strong>Courses &amp; Classes</strong> in this manual.</p>
<p>Save with <strong>Save Home Page Setting</strong>. Section introductions appear immediately on the homepage.</p>
<p class="text-muted">Note: if a tab shows no body, its page was not ticked or has an empty short description.</p>
HTML,
            ],

            'contact' => [
                'title' => 'Contact Page & “Drop Us A Message”',
                'icon' => 'contact_mail',
                'keywords' => 'contact map email phone address message form drop us a message faq',
                'html' => <<<'HTML'
<p>Location: Front Setting → <strong>Contact</strong> (<code>/admin/setting/contact</code>). Public page: <code>/contact</code>.</p>
<h6>Fields</h6>
<ul>
  <li><strong>Map</strong> – place name/address used by the embedded Google Map (e.g. <code>pusoe</code> or “Purbanchal University School of Engineering, Biratnagar”).</li>
  <li><strong>Phone / Email</strong> – shown in the “Give us a call” / “Send us an email” cards and used as the recipient for contact-form messages.</li>
  <li><strong>Address</strong> – rich-text address shown in “Come see us”.</li>
  <li><strong>Others</strong> – use <strong>Add New</strong> to add extra contact people (name, designation, phone, email). They appear below the main cards.</li>
</ul>
<h6>Drop Us A Message form</h6>
<ul>
  <li>Visitors can submit Name, Email (optional), Subject and Message.</li>
  <li>Messages are queued in <code>office_mails</code> and delivered by the <code>php artisan email:office</code> command (Office 365 sender). Keep that sender configured/scheduled.</li>
  <li>Spam protections are built in: CSRF token, hidden honeypot field, a signed minimum-time check (2 seconds), a 10-minute per-email cooldown, a link-count limit, and rate limiting. Bots that trip them see a generic “Thank you” without anything being stored.</li>
</ul>
HTML,
            ],

            'meta' => [
                'title' => 'Sharing / SEO Meta',
                'icon' => 'share',
                'keywords' => 'meta seo sharing og image description keywords facebook preview',
                'html' => <<<'HTML'
<p>Location: Front Setting → <strong>Sharing</strong> (<code>/admin/setting/meta</code>).</p>
<ul>
  <li><strong>Description</strong> – meta description and social preview text.</li>
  <li><strong>Keywords</strong> – comma-separated keywords.</li>
  <li><strong>Image</strong> – Open Graph / social share image (use a 1200×630 image where possible).</li>
</ul>
<p>Save with <strong>Save Meta</strong>. These values drive the public page head and social-share previews.</p>
HTML,
            ],

            'footer' => [
                'title' => 'Footer',
                'icon' => 'view_agenda',
                'keywords' => 'footer about quick links important links map desc title links',
                'html' => <<<'HTML'
<p>Location: Front Setting → <strong>Footer</strong> (<code>/admin/setting/footer</code>).</p>
<ul>
  <li><strong>Title / Description</strong> – the “About …” column in the footer.</li>
  <li><strong>Footer links (groups 1–3)</strong> – add link rows (title + URL) for the Quick Links / Important Links columns. Use the add buttons to create more rows, then fill each Title/Link pair.</li>
  <li><strong>Footer 4 (map)</strong> – location text used to build the embedded map.</li>
</ul>
<p>Social icons and the copyright line under the footer come from Social Links and Copyright settings. Save with <strong>Save Footer</strong>.</p>
<p class="text-muted">Deleting every row in a group leaves that column empty — keep at least one link per column.</p>
HTML,
            ],

            'menu' => [
                'title' => 'Menus (Header Navigation)',
                'icon' => 'menu',
                'keywords' => 'menu navigation header dropdown parent child order sn link custom link',
                'html' => <<<'HTML'
<p>Location: Front Setting → <strong>Menus</strong> (<code>/admin/menu</code>). This builds the public header navigation.</p>
<h6>Concepts</h6>
<ul>
  <li><strong>Header menu</strong> – a dropdown parent (e.g. PROGRAMS). Only its name and sort order are shown; it has no link itself.</li>
  <li><strong>Normal menu</strong> – a direct link (e.g. HOME, NOTICE).</li>
  <li><strong>Child menu</strong> – a link inside a dropdown.</li>
  <li><strong>SN</strong> – sort order number; lower values appear first.</li>
</ul>
<h6>Add a menu</h6>
<ol>
  <li>Click <strong>New Menu</strong> (top level) or the <code>+</code> / <strong>add</strong> button on a header row (child).</li>
  <li>Enter the <strong>Title</strong> and choose a <strong>Type</strong>:
    <ul>
      <li><strong>Header</strong> – dropdown parent (top level only).</li>
      <li><strong>Page types</strong> (About, News, Programs, Custom Pages, …) – pick a specific page.</li>
      <li><strong>Event / Gallery / Team</strong> – pick one item.</li>
      <li><strong>Other Link</strong> – Home, Events listing, Galleries listing, Downloads, Teams, Contact, or a section listing.</li>
      <li><strong>Custom Link</strong> – any full URL (external sites allowed).</li>
    </ul>
  </li>
  <li>Set <strong>SN</strong> and click <strong>Add Menu</strong>.</li>
</ol>
<h6>Edit &amp; delete</h6>
<ul>
  <li>Click the pencil/<strong>edit</strong> button. The form now reloads the saved Title, Type, Link and SN.</li>
  <li>To delete, click <strong>delete</strong> and type <strong>YES</strong> when prompted. A header with children cannot be deleted until its children are removed.</li>
  <li>Header rows have an inline title + SN with a <strong>save</strong> button for quick renames.</li>
</ul>
<p class="text-muted">Menu changes write the cached header fragment immediately; the public navigation updates without a cache command.</p>
HTML,
            ],

            'slider' => [
                'title' => 'Sliders (Homepage Hero)',
                'icon' => 'view_carousel',
                'keywords' => 'slider hero carousel banner image mobile image owl title subtitle button',
                'html' => <<<'HTML'
<p>Location: Front Setting → <strong>Sliders</strong> (<code>/admin/setting/slider</code>). Public position: top of the homepage hero carousel.</p>
<h6>Add a slide</h6>
<ol>
  <li>Click <strong>Add</strong>. Upload a desktop <strong>Image</strong>. Optionally upload a <strong>Mobile Image</strong> (if omitted, the desktop image is reused).</li>
  <li>Optional: <strong>Title</strong>, <strong>Subtitle</strong>, <strong>Button text</strong>, button colours (fg/bg), and a link:
    <ul>
      <li><strong>Other Link</strong> – pick a page/section from the dropdown.</li>
      <li><strong>Custom Link</strong> – type any URL.</li>
    </ul>
  </li>
  <li>Save. The carousel updates immediately.</li>
</ol>
<h6>Slide styles</h6>
<ul>
  <li>Title <em>and</em> subtitle both empty → full-bleed image slide.</li>
  <li>Otherwise → image background with overlay text and button.</li>
</ul>
<h6>Edit &amp; delete</h6>
<ul>
  <li><strong>Edit</strong> replaces images when new files are uploaded. To change text/link colours, tick <strong>Change Link</strong> first.</li>
  <li><strong>Delete</strong> removes the slide from the carousel.</li>
  <li>Order follows creation order — there is no sort field; delete and re-add to reorder.</li>
</ul>
<p class="text-muted">Tip: use wide images (at least 1600px) for a sharp hero. Very tall images will be cropped by the carousel.</p>
HTML,
            ],

            'popup' => [
                'title' => 'Popups (Modal & Multiple Links)',
                'icon' => 'web_asset',
                'keywords' => 'popup modal announcement buttons links activate deactivate image overlay',
                'html' => <<<'HTML'
<p>Location: Front Setting → <strong>Popups</strong> (<code>/admin/setting/popup</code>). The active popup appears as a modal on the homepage.</p>
<h6>Add a popup</h6>
<ol>
  <li>Upload a desktop <strong>Image</strong> (required) and optionally a <strong>Mobile Image</strong>.</li>
  <li>Under <strong>Popup Links</strong>, click <strong>+ Add Link</strong> for each button you want, then for each row choose:
    <ul>
      <li><strong>Type</strong>: Page, Page/Section listing, Event, Gallery, Team, or Custom URL.</li>
      <li><strong>Target</strong>: the item (or type a custom URL).</li>
      <li><strong>Button text</strong>: e.g. “Apply Now”, “View In Detail”.</li>
    </ul>
  </li>
  <li>Use <strong>Remove</strong> on a row to delete that button. A popup can have one link, many links, or none (image only).</li>
  <li>Save, then click <strong>Activate/Deactivate</strong> to control visibility. Only the active popup is shown.</li>
</ol>
<h6>Edit</h6>
<p>Click <strong>Edit</strong>. Existing links load back into the repeater (including legacy single <code>url</code> popups). Replace images by uploading new files; removing every link hides the buttons.</p>
<h6>Tips</h6>
<ul>
  <li>Keep announcement text inside the image large and readable; buttons sit at the bottom of the modal.</li>
  <li>Do not activate more than one announcement at a time unless the active one has been deactivated first.</li>
</ul>
HTML,
            ],

            'gallery' => [
                'title' => 'Gallery Types & Images',
                'icon' => 'collections',
                'keywords' => 'gallery images photos upload thumbnail icon type album',
                'html' => <<<'HTML'
<p>Sidebar → <strong>Gallery</strong>. Public pages: <code>/galleries</code> and <code>/gallery/{id}</code>.</p>
<h6>Gallery types</h6>
<ol>
  <li>On the type list, enter a <strong>Name</strong>, upload an <strong>Icon</strong>, and save.</li>
  <li>Use the inline <strong>Update</strong> controls to rename or replace the icon.</li>
  <li><strong>Del</strong> removes the type <em>and all its images</em>.</li>
  <li>Click <strong>Manage</strong> to open its image manager.</li>
</ol>
<h6>Images</h6>
<ol>
  <li>Click <strong>select Files</strong>, choose one or more images (they preview first).</li>
  <li>Click <strong>Upload Files</strong>. Thumbnails are generated automatically (250px).</li>
  <li>Click the <code>X</code> on an image to delete it.</li>
</ol>
<p class="text-muted">There is no per-image edit screen — delete and re-upload to replace an image. Keep a sensible order by uploading in the intended sequence.</p>
HTML,
            ],

            'download' => [
                'title' => 'Download Types & Files',
                'icon' => 'download',
                'keywords' => 'download files pdf documents type upload attachment',
                'html' => <<<'HTML'
<p>Sidebar → <strong>Downloads</strong>. Public page: <code>/downloads</code>.</p>
<h6>Download types</h6>
<ul>
  <li>Add a type with <strong>Add Download Type</strong> (name + optional parent).</li>
  <li>Edit the name inline, or delete the type. Deleting a type removes its files from the listing.</li>
</ul>
<h6>Files</h6>
<ol>
  <li>Open <strong>Manage</strong> for a type.</li>
  <li>Enter a <strong>Title</strong>, choose the <strong>File</strong> (PDFs, documents, etc.), and click <strong>Add Download</strong>.</li>
  <li>The file appears on the public downloads page with its type.</li>
  <li>Click <strong>Del</strong> to remove a file. There is no file-edit screen — delete and re-upload to replace.</li>
</ol>
<p class="text-muted">Use clear file titles (“Admission form 2026.pdf”) so visitors can find them. Dangerous file types (scripts/executables) are rejected by the upload guard.</p>
HTML,
            ],

            'team' => [
                'title' => 'Teams & Team Members',
                'icon' => 'people',
                'keywords' => 'team members faculty staff photo designation email phone profile family',
                'html' => <<<'HTML'
<p>Sidebar → <strong>Teams</strong>. Public pages: <code>/teams</code>, <code>/team/{type}</code>, <code>/team/member/{id}</code>.</p>
<h6>Team types</h6>
<ul>
  <li><strong>Add team Type</strong> creates a group (e.g. Faculty, Administration). Types can be nested under a parent.</li>
  <li>Rename inline, or delete the type (members go with it — check first).</li>
</ul>
<h6>Members</h6>
<ol>
  <li>Open <strong>Manage</strong> for a type → <strong>Add</strong>.</li>
  <li>Fill in <strong>Name, Email, Phone, Designation</strong> (required), plus Address, Facebook/Twitter/LinkedIn, Description and <strong>SN</strong> (sort order).</li>
  <li>Upload a <strong>photo</strong>. Save with <strong>Save Member</strong>.</li>
</ol>
<h6>Edit &amp; delete</h6>
<ul>
  <li><strong>Edit</strong> loads the saved member; uploading a new photo replaces the old one.</li>
  <li>To delete, use the member’s <strong>del</strong> link and confirm by typing <code>yes</code> when prompted.</li>
</ul>
<p class="text-muted">Use square, well-lit headshots for a consistent “Family” page.</p>
HTML,
            ],

            'page-about' => [
                'title' => 'About Us Pages',
                'icon' => 'info',
                'keywords' => 'about page about us intro history short description photo published listing',
                'html' => <<<'HTML'
<p>Sidebar → <strong>About Us → Add About Us / List About Us</strong>. Admin: <code>/admin/page/add/@about</code>. Public: <code>/page/@about</code> (listing) and <code>/page/{id}</code> (detail).</p>
<p>About pages introduce the institution — history, mission and overview. They also feed the homepage <strong>About Us</strong> tabs.</p>
<h6>Create</h6>
<ol>
  <li>Open <strong>Add About Us</strong>.</li>
  <li>Upload a <strong>photo</strong>, enter a <strong>Title</strong> and a 1–2 line <strong>Short description</strong>.</li>
  <li>Write the full text in the <strong>Description</strong> editor, then save.</li>
</ol>
<h6>Edit &amp; delete</h6>
<ul>
  <li>Open <strong>List About Us</strong>, click <strong>Edit</strong>. Upload a new photo only if you want to replace it.</li>
  <li><strong>del</strong> removes the page.</li>
</ul>
<p class="text-muted">Homepage link: tick this page under <strong>Front Setting → HomePage → About tabs</strong> to show it as a tab; the tab body uses the short description.</p>
HTML,
            ],

            'page-department' => [
                'title' => 'Department Pages',
                'icon' => 'apartment',
                'keywords' => 'department dept office unit page photo description',
                'html' => <<<'HTML'
<p>Sidebar → <strong>Departments → Add Department / List Departments</strong>. Admin: <code>/admin/page/add/@dept</code>. Public: <code>/page/@dept</code>, <code>/page/{id}</code>.</p>
<p>Use for academic/administrative units (e.g. Civil Engineering Department, Administration Office).</p>
<h6>Create</h6>
<ol>
  <li>Open <strong>Add Department</strong>, upload a <strong>photo</strong>, add <strong>Title</strong> and <strong>Short description</strong>.</li>
  <li>Write the department overview in <strong>Description</strong> and save.</li>
</ol>
<h6>Edit &amp; delete</h6>
<ul>
  <li>Edit from <strong>List Departments</strong>; replace the photo by uploading a new file.</li>
  <li><strong>del</strong> removes the department page.</li>
</ul>
<p class="text-muted">Link it from <strong>Menus → Departments</strong> so visitors can reach it from the header.</p>
HTML,
            ],

            'page-program' => [
                'title' => 'Program Pages (BE / MSc / ME)',
                'icon' => 'school',
                'keywords' => 'program be msc me degree civil computer electrical electronics fee lab achievements duration seats',
                'html' => <<<'HTML'
<p>Sidebar → <strong>Programs → Add Program / List Programs</strong>. Admin: <code>/admin/page/add/@prog</code>. Public detail: <code>/page/{id}</code> (rich program template).</p>
<p class="text-muted">Legacy note: the homepage “Our Programs” grid no longer reads from here. New class/course entries should be created in the <strong>Courses</strong> module (see “Courses &amp; Classes” in this manual), which has its own tables. Existing program pages still open normally at their old links.</p>
<h6>Create a program</h6>
<ol>
  <li>Upload a <strong>photo</strong> (used on the homepage card).</li>
  <li><strong>Title</strong> – full program name (e.g. “Bachelor in Civil Engineering”).</li>
  <li><strong>Short description</strong> – shown on the homepage card; keep it to 1–2 lines.</li>
  <li>Fill the program fields:
    <ul>
      <li><strong>Short Name</strong> (e.g. BE-Civil)</li>
      <li><strong>About</strong> – eligibility, duration and seats</li>
      <li><strong>Fee Structure</strong> – semester-wise fees</li>
      <li><strong>Lab</strong> – laboratory facilities</li>
      <li><strong>Achievements</strong> – outcomes and highlights</li>
    </ul>
  </li>
  <li>Save. It appears in “Our Programs” and, if linked, under <strong>Menus → Programs</strong>.</li>
</ol>
<h6>Edit &amp; delete</h6>
<ul>
  <li>Edit from <strong>List Programs</strong>.</li>
  <li><strong>del</strong> removes the program (and its homepage card).</li>
</ul>
<p class="text-muted">The homepage intro text for this section is edited under <strong>Front Setting → HomePage</strong>.</p>
HTML,
            ],

            'courses' => [
                'title' => 'Courses & Classes (New Module)',
                'icon' => 'school',
                'keywords' => 'courses classes categories grade primary lower secondary secondary fees duration lessons seats rating instructor enrolled quizzes language skill level certificate assessments',
                'html' => <<<'HTML'
<p>Sidebar → <strong>Courses</strong>. Admin: <code>/admin/course</code>. Public: <code>/courses</code> (listing with category filters) and <code>/course/{slug}</code> (detail). This module uses its own <code>courses</code> and <code>course_categories</code> tables — separate from the legacy Programs pages.</p>
<h6>For this school (up to Grade 10)</h6>
<p>Seeded entries are the three levels: <strong>Primary (Grade 1–5)</strong>, <strong>Lower Secondary (Grade 6–8)</strong> and <strong>Secondary (Grade 9–10)</strong>. The homepage does not showcase them; they are reachable from <strong>Menus → Programs → All Classes</strong>. Add more classes (e.g. ECD/Nursery, KG) as new courses when needed.</p>
<h6>Add / edit a course</h6>
<ol>
  <li>Click <strong>Add Course</strong>. Upload a <strong>photo</strong>, enter the <strong>Title</strong> (e.g. “Secondary Classes (Grade 9–10)”).</li>
  <li><strong>Slug</strong> – leave blank to auto-generate from the title (the public URL is <code>/course/{slug}</code>).</li>
  <li><strong>Category</strong> – optional grouping; manage categories under <strong>Categories</strong> (deleting a category makes its courses uncategorized, it never deletes courses).</li>
  <li><strong>Short Description</strong> – one or two lines shown on cards. <strong>Full Description</strong> – rich text shown on the detail page (fee tables belong here, not in the Fee field).</li>
  <li>Eduka-style parameters (all optional, shown only when filled): <strong>Fee</strong> (plain text like “Rs. 75,000 / year” — shown as the orange pill; do not paste HTML tables here), <strong>Duration</strong>, <strong>Lessons</strong>, <strong>Seats</strong>, <strong>Rating</strong> (0–5) and <strong>Rating Count</strong>.</li>
  <li>Eduka-style course info: <strong>Instructor/Teacher Name + Photo</strong>, <strong>Students Enrolled</strong>, <strong>Quizzes</strong>, <strong>Language</strong>, <strong>Skill Level</strong>, <strong>Location/Mode</strong>, and the <strong>Certificate</strong> / <strong>Assessments</strong> ticks. These appear in the detail page’s Course Info card, Course Features list, and (instructor/enrolled) on course cards.</li>
  <li><strong>Sort Order</strong> – lower numbers first. <strong>Active</strong> – untick to hide the class from the website without deleting it.</li>
</ol>
<h6>Delete</h6>
<p>Click <strong>Delete</strong> on the list and confirm. Deleting removes the entry only; its photo file stays on disk (harmless).</p>
<h6>Front-end behaviour</h6>
<ul>
  <li>Listing filters by category server-side (<code>?category=slug</code>) and paginates 9 per page.</li>
  <li>Detail page shows meta boxes (duration/lessons/seats/rating/fee), Course Info, Course Features, other courses, and an Enroll/Apply button linking to Contact.</li>
</ul>
<p class="text-muted">Production setup after deploying: <code>php artisan migrate</code> then <code>php artisan db:seed --class=CourseSeeder</code> (seeds the three grade levels once; safe to re-run).</p>
HTML,
            ],

            'achievements-alumni' => [
                'title' => 'Achievements & Alumni Pages',
                'icon' => 'emoji_events',
                'keywords' => 'achievements alumni batch success stories name designation organization location photo infinite scroll',
                'html' => <<<'HTML'
<p>Two new page types with their own public URLs, like Arniko:</p>
<ul>
  <li><strong>Achievements</strong>: <code>/achievements</code> listing, each entry at <code>/page/{id}</code>. Homepage shows the latest 4.</li>
  <li><strong>Alumni</strong>: <code>/alumni</code> listing, each profile at <code>/page/{id}</code>. Homepage “Success Stories” shows the latest 4.</li>
</ul>
<h6>Add an achievement</h6>
<ol>
  <li>Sidebar → <strong>Achievements → Add</strong> (or Pages → Achievements).</li>
  <li>Upload a <strong>photo</strong>, enter the <strong>Title</strong> (award/result name) and a 1–2 line <strong>Short description</strong>, then the details in <strong>Description</strong>.</li>
</ol>
<h6>Add an alumnus</h6>
<ol>
  <li>Sidebar → <strong>Alumni → Add</strong>.</li>
  <li><strong>Photo</strong> = alumnus photo. <strong>Title</strong> = full name. <strong>Short description</strong> = current-info one-liner shown on the card.</li>
  <li>Fill the extra fields: <strong>Batch</strong> (e.g. “2078 BS”), <strong>Current Designation</strong>, <strong>Current Organization</strong>, <strong>Current Location</strong>, and <strong>Success Story</strong> (rich text shown on the profile page).</li>
</ol>
<h6>How they display</h6>
<ul>
  <li>Alumni cards show photo, batch badge, name, “Designation at Organization”, location and the short info. Cards open the profile page (photo, batch, current role/place, story, other alumni).</li>
  <li>The alumni listing loads <strong>12 at a time with infinite scroll</strong> as the visitor scrolls (<code>/alumni/load?page=N</code>); batch filter chips filter on the server across all pages.</li>
  <li>Add <strong>ACHIEVEMENTS</strong> (<code>/achievements</code>) and <strong>ALUMNI</strong> (<code>/alumni</code>) items under <strong>Menus</strong> to show them in the header.</li>
</ul>
<p class="text-muted">Keep alumni photos square/portrait if possible; the card crops the top of the image.</p>
HTML,
            ],

            'page-news' => [
                'title' => 'News Pages',
                'icon' => 'newspaper',
                'keywords' => 'news article story announcement campus news photo content gallery',
                'html' => <<<'HTML'
<p>Sidebar → <strong>News → Add News / List News</strong>. Admin: <code>/admin/page/add/@news</code>. Public listing: <code>/page/@news</code>; detail: <code>/page/{id}</code>. The 4 newest items also appear in the homepage “Latest News”.</p>
<h6>Create a news item</h6>
<ol>
  <li>Upload a <strong>photo</strong>, add a catchy <strong>Title</strong> and a 1–2 line <strong>Short description</strong>.</li>
  <li>Write the full story in <strong>Content</strong>.</li>
  <li>Save — it is published immediately in the listing and (if among the newest) on the homepage.</li>
</ol>
<h6>Edit &amp; delete</h6>
<ul>
  <li>Edit from <strong>List News</strong>; upload a new photo to replace it.</li>
  <li><strong>del</strong> removes the article.</li>
</ul>
<p class="text-muted">Order: newest first. There is no draft/schedule flag — write the whole article before saving if you want to control timing.</p>
HTML,
            ],

            'page-facility' => [
                'title' => 'Facility Pages',
                'icon' => 'local_library',
                'keywords' => 'facility facilities laboratories sports wifi infrastructure campus',
                'html' => <<<'HTML'
<p>Sidebar → <strong>Facilities → Add Facility / List Facilities</strong>. Admin: <code>/admin/page/add/@fac</code>. Public: <code>/page/@fac</code>, <code>/page/{id}</code>. The newest 4 also appear as the three hero tiles on the homepage.</p>
<h6>Create</h6>
<ol>
  <li>Upload a facility <strong>photo</strong>, add <strong>Title</strong> (e.g. “Laboratories”, “Dedicated WiFi”) and a short <strong>Short description</strong>.</li>
  <li>Write details in <strong>Description</strong> and save.</li>
</ol>
<h6>Edit &amp; delete</h6>
<ul>
  <li>Edit from <strong>List Facilities</strong>.</li>
  <li><strong>del</strong> removes the facility (and its homepage tile if it was among the newest 4).</li>
</ul>
HTML,
            ],

            'page-faculty' => [
                'title' => 'Faculty Pages',
                'icon' => 'groups',
                'keywords' => 'faculty faculties department faculty page photo description',
                'html' => <<<'HTML'
<p>Sidebar → <strong>Faculties → Add Faculty / List Faculties</strong>. Admin: <code>/admin/page/add/@fau</code>. Public: <code>/page/@fau</code>, <code>/page/{id}</code>.</p>
<p>Use for faculty-level pages (e.g. Faculty of Engineering). For individual people, use <strong>Teams</strong> instead.</p>
<h6>Create</h6>
<ol>
  <li>Upload a <strong>photo</strong>, add <strong>Title</strong> and <strong>Short description</strong>.</li>
  <li>Write the overview in <strong>Description</strong> and save.</li>
</ol>
<h6>Edit &amp; delete</h6>
<ul>
  <li>Edit from <strong>List Faculties</strong>.</li>
  <li><strong>del</strong> removes the faculty page.</li>
</ul>
HTML,
            ],

            'page-notice' => [
                'title' => 'Notice Pages (+ Documents)',
                'icon' => 'campaign',
                'keywords' => 'notice notices announcement document pdf attachment latest notices homepage',
                'html' => <<<'HTML'
<p>Sidebar → <strong>Notices → Add Notice / List Notices</strong>. Admin: <code>/admin/page/add/@not</code>. Public listing: <code>/page/@not</code>; detail: <code>/page/{id}</code>. The homepage “Latest Notices” shows the 8 newest.</p>
<h6>Create a notice</h6>
<ol>
  <li>Enter the <strong>Title</strong> and <strong>Short description</strong>. Notices do not require a photo.</li>
  <li>Write the body in <strong>Content</strong>.</li>
  <li>To attach files, click <strong>Add File/Image</strong>, choose the <strong>file</strong> (PDF/image/docx), enter a <strong>File Name</strong>, and repeat for more.</li>
  <li>Save. The notice joins the listing, the homepage panel, and any documents become downloadable from its detail page.</li>
</ol>
<h6>Edit &amp; delete</h6>
<ul>
  <li>Edit text/photo from <strong>List Notices → Edit</strong>.</li>
  <li>Remove an attached document with its control on the edit screen; add more with <strong>Add File/Image</strong>.</li>
  <li><strong>del</strong> removes the notice and its documents.</li>
</ul>
<p class="text-muted">Note: the homepage date uses the notice’s last-updated date, so editing a notice bumps its date on the homepage panel.</p>
HTML,
            ],

            'page-career' => [
                'title' => 'Career / Vacancy Pages',
                'icon' => 'work',
                'keywords' => 'career careers vacancy job opening employment document',
                'html' => <<<'HTML'
<p>Sidebar → <strong>Careers → Add Career / List Careers</strong>. Admin: <code>/admin/page/add/@career</code>. Public listing: <code>/page/@career</code>; detail: <code>/page/{id}</code>.</p>
<h6>Create a vacancy</h6>
<ol>
  <li>Add the position <strong>Title</strong> and a short summary.</li>
  <li>Write requirements, deadline and how to apply in <strong>Content</strong>.</li>
  <li>Optionally click <strong>Add File/Image</strong> to attach a vacancy notice (PDF) with a display name.</li>
  <li>Save — it is published in the Careers listing immediately.</li>
</ol>
<h6>Edit, close &amp; delete</h6>
<ul>
  <li>Edit text or remove documents from <strong>List Careers → Edit</strong>.</li>
  <li>When a vacancy closes, delete it (there is no “closed” flag) — or retitle it with the closing date in the title.</li>
</ul>
HTML,
            ],

            'page-message' => [
                'title' => 'Message From Pages',
                'icon' => 'chat_bubble',
                'keywords' => 'message from director principal person name designation contact long message',
                'html' => <<<'HTML'
<p>Sidebar → <strong>Message From → Add Message From / List Message From</strong>. Admin: <code>/admin/page/add/@msg</code>. Public detail uses a dedicated message layout.</p>
<h6>Create a message</h6>
<ol>
  <li>Upload the person’s <strong>photo</strong>.</li>
  <li>Fill in the person fields: <strong>Title</strong> (page title), <strong>Person Name</strong>, <strong>Person Designation</strong>, <strong>Person Contact</strong>, and <strong>Short description</strong>.</li>
  <li>Write the full text in <strong>Long Message</strong> and save.</li>
</ol>
<h6>Edit &amp; delete</h6>
<ul>
  <li>Edit from <strong>List Message From</strong>; replace the photo by uploading a new file.</li>
  <li><strong>del</strong> removes the message page.</li>
</ul>
<p class="text-muted">Homepage: tick this page under <strong>Front Setting → HomePage → About tabs</strong> to feature it (e.g. “Message From Director”).</p>
HTML,
            ],

            'page-club' => [
                'title' => 'Club Pages',
                'icon' => 'groups',
                'keywords' => 'club clubs student clubs pcrt puset icon society',
                'html' => <<<'HTML'
<p>Sidebar → <strong>Clubs → Add Club / List Clubs</strong>. Admin: <code>/admin/page/add/@club</code>. Public: <code>/page/@club</code>, <code>/page/{id}</code>.</p>
<h6>Create a club</h6>
<ol>
  <li>Upload a club <strong>photo</strong>/logo, add <strong>Title</strong> (e.g. PCRT, PUSET, ICON) and a short <strong>Short description</strong>.</li>
  <li>Write activities and membership info in <strong>Description</strong> and save.</li>
</ol>
<h6>Edit &amp; delete</h6>
<ul>
  <li>Edit from <strong>List Clubs</strong>.</li>
  <li><strong>del</strong> removes the club page.</li>
</ul>
<p class="text-muted">Link clubs from <strong>Menus → Clubs</strong> (dropdown) so students can find them from the header.</p>
HTML,
            ],

            'page-custom' => [
                'title' => 'Custom Pages (Free-form)',
                'icon' => 'note_add',
                'keywords' => 'custom page freeform admissions convocation publish menu link standalone',
                'html' => <<<'HTML'
<p>Sidebar → <strong>Custom Pages → Add Custom Page / List Custom Pages</strong>. Admin: <code>/admin/page/add/@custom</code>. Public detail: <code>/page/{id}</code>; the section listing is at <code>/page/@custom</code>.</p>
<p>Custom Pages are general-purpose pages that do not fit About, Programs, News, etc. — for example “Admissions 2026”, “Convocation”, “Scholarship” or a one-off announcement page.</p>
<h6>Create &amp; publish</h6>
<ol>
  <li>Open <strong>Add Custom Page</strong>.</li>
  <li>Upload a <strong>photo</strong> (used on cards/detail), add a <strong>Title</strong> and a 1–2 line <strong>Short description</strong>.</li>
  <li>Write the full body in <strong>Content</strong>, then save. Publishing is immediate — there is no draft flag, so finish the content first.</li>
</ol>
<h6>Link it to the menu</h6>
<ol>
  <li>Go to <strong>Menus → New Menu</strong> (or edit an existing item).</li>
  <li>Set <strong>Type = Custom Pages</strong> and pick your page from the <strong>Links</strong> dropdown (or use <strong>Other Link</strong> for the whole Custom Pages listing).</li>
  <li>Save. The header shows the link straight away.</li>
</ol>
<h6>Edit &amp; delete</h6>
<ul>
  <li>Edit from <strong>List Custom Pages</strong>; upload a new photo to replace it.</li>
  <li><strong>del</strong> removes the page. If a menu item still points to it, the link will 404 — remove/update that menu item too.</li>
</ul>
HTML,
            ],

            'event-faq' => [
                'title' => 'Events & FAQs',
                'icon' => 'event',
                'keywords' => 'event faq question answer date time venue schedule',
                'html' => <<<'HTML'
<h6>Events</h6>
<p>Sidebar → <strong>Events</strong> (Add Event / List Events). Public: <code>/events</code>, <code>/event/{id}</code>.</p>
<ul>
  <li>Required: Title, venue/address, start/end dates, start/end times.</li>
  <li>Optional: photo, short description, full description.</li>
  <li>Edit replaces the photo when a new file is uploaded; delete removes the event.</li>
</ul>
<h6>FAQs</h6>
<p>Front Setting → <strong>Faqs</strong> (<code>/admin/faq</code>). Public: questions appear on the Contact page, each linking to <code>/faq/{id}</code>.</p>
<ul>
  <li><strong>Add</strong>: Question (<code>q</code>) + Answer (<code>a</code>).</li>
  <li><strong>Edit</strong> updates the text; <strong>Del/delete</strong> removes it.</li>
</ul>
HTML,
            ],

            'profile' => [
                'title' => 'Your Profile, Change Password & Activity Log',
                'icon' => 'person',
                'keywords' => 'profile change password audit log activity who did what security history',
                'html' => <<<'HTML'
<p>Sidebar → <strong>Profile</strong> (<code>/admin/profile</code>), or the name menu at the top right.</p>
<h6>Update your details</h6>
<p>Change your name or email in <strong>Profile Details</strong> and save. Your email must stay unique across all users.</p>
<h6>Change password</h6>
<ol>
  <li>Enter your <strong>current password</strong>, then a <strong>new password</strong> (minimum 8 characters; a mix of letters, numbers and symbols is recommended) and its confirmation.</li>
  <li>The new password must differ from the current one.</li>
  <li>On success you are signed out on other devices/sessions, and the change is recorded in the activity log.</li>
</ol>
<h6>Activity / audit log</h6>
<p>Open <strong>View Activity Log</strong> (<code>/admin/profile/activity</code>) to see a paginated history of mutating admin actions: who did what, when, from which IP, which URL, and a sanitized payload. Passwords, CSRF tokens and uploaded-file contents are never stored. Use the search box to filter by description, event or URL.</p>
<p class="text-muted">If you see an action you do not recognise, change your password immediately and tell the site administrator.</p>
HTML,
            ],

            'website-theme' => [
                'title' => 'Website Theme, Fonts & Dev Address (8123)',
                'icon' => 'palette',
                'keywords' => 'theme2 eduka font roboto yantramanav colors header apply now launch 8123 app_url serve overflow image width table',
                'html' => <<<'HTML'
<p>The public site is served by <strong>theme2</strong> (Eduka-style), separate from the legacy theme1. Admin pages are unaffected.</p>
<h6>Appearance</h6>
<ul>
  <li><strong>Fonts:</strong> Roboto (body/nav) + Yantramanav (headings), loaded from Google Fonts in <code>public/theme2/css/main.css</code>.</li>
  <li><strong>Colours:</strong> deep teal-green primary + orange accent, flat colours only (no gradients). The orange <strong>Apply Now</strong> header button links to Contact.</li>
  <li><strong>Styles live in:</strong> <code>public/theme2/css/main.css</code> and <code>public/theme2/js/main.js</code>; theme2 Blade views are under <code>resources/views/theme2/</code>.</li>
</ul>
<h6>Dev address (always 8123)</h6>
<ul>
  <li><code>APP_URL=http://127.0.0.1:8123</code> in <code>.env</code>. Menu/slider/footer links in the database and cached fragments were rewritten to this host.</li>
  <li>Start the site with <code>serve-8123.bat</code> (project root) or VS Code: <strong>Launch Site (8123)</strong> in <code>.vscode/launch.json</code> (pinned URL <code>http://127.0.0.1:8123</code>, starts the <code>serve-8123</code> task).</li>
  <li>If you ever move to another port/domain: update <code>APP_URL</code>, re-run <code>php artisan blade:rerender</code>, and update menu links under <strong>Menus</strong>.</li>
</ul>
<h6>Content overflow (wide images/tables)</h6>
<ul>
  <li>Scanned notices and pasted tables in Description editors can be wider than the page column. The theme now scales description images to the column width, lets wide tables scroll sideways inside the content box, wraps long words/links, and prevents sideways page scrolling (<code>overflow-x: clip</code>).</li>
  <li>Best practice remains: resize very large scans before uploading, and keep tables narrow (few columns). If a future editor paste still looks wrong, check the image’s fixed width attribute in the editor content.</li>
  <li>Missing upload files (e.g. after a partial folder copy) automatically fall back to a flat placeholder image. Re-upload the real file in Admin to replace it.</li>
</ul>
HTML,
            ],

            'troubleshooting' => [
                'title' => 'Troubleshooting & Best Practices',
                'icon' => 'help',
                'keywords' => 'troubleshoot help error not showing cache refresh upload rejected stale menu slider popup name sn',
                'html' => <<<'HTML'
<h6>“I saved it but the website hasn’t changed”</h6>
<ul>
  <li>Most website content (pages, programs, events, news, teams) is read live from the database — a hard refresh (<code>Ctrl+F5</code>) is usually enough.</li>
  <li>Generated fragments (header menu, hero slider, popup, latest notices, footer/social/copy, meta) are written as cached Blade files. Saving the related admin form regenerates them. If you changed data outside the admin (database import, manual edit), ask an administrator to run:</li>
</ul>
<pre>php artisan blade:rerender</pre>
<p>Use <code>--only=menu,popup,slider,notice,meta,footer</code> for a single area, and <code>--clear</code> to also clear compiled views.</p>
<h6>“Upload rejected”</h6>
<ul>
  <li>PHP code renamed to <code>.jpg</code>, double extensions (<code>shell.php.jpg</code>), <code>.htaccess</code> and script payloads are rejected by the upload guard. Upload real images/documents only.</li>
  <li>If a legitimate image fails, re-save it as JPG/PNG and try again; check the file is not actually a renamed script.</li>
</ul>
<h6>“The new page is not in the menu”</h6>
<p>Pages do not appear in the header automatically. Go to <strong>Menus</strong>, edit or create the item, choose its page type, and select the page.</p>
<h6>“About tabs are empty on the homepage”</h6>
<p>Tick the pages under <strong>HomePage settings → About tabs</strong> and give each a short description.</p>
<h6>Breadcrumbs &amp; navigation</h6>
<p>Every admin page shows a breadcrumb (Dashboard / …). The active sidebar item is highlighted. The header search searches this manual.</p>
<h6>“The page scrolls sideways / a notice scan is cut off”</h6>
<ul>
  <li>Theme2 scales description images to the column width and lets wide tables scroll inside the content box, so editor content should no longer push the whole page sideways.</li>
  <li>If a table still looks cramped, reduce its columns in the editor or attach the notice as a PDF document instead of a scanned image (Notices support file attachments).</li>
  <li>A grey “Image” placeholder means that upload file is missing on the server — re-upload it from the page’s Edit screen.</li>
</ul>
<h6>Golden rules</h6>
<ul>
  <li>Preview the public page after saving (open the frontend in a new tab).</li>
  <li>Keep titles short and descriptions to 1–2 lines for cards.</li>
  <li>Use Activate/Deactivate for popups instead of deleting announcement history.</li>
  <li>Log out on shared machines; never share admin credentials.</li>
  <li>Back up the database and <code>public/uploads</code> before bulk changes.</li>
</ul>
HTML,
            ],

            'students' => [
                'title' => 'Students (List, Add, Photo, House, Mass Add)',
                'icon' => 'groups',
                'keywords' => 'student add edit photo image house mass add mass insert approve detail rollno',
                'html' => <<<'HTML'
<p>Location: sidebar → <strong>Student</strong> (<code>/admin/student</code>).</p>
<h6>List &amp; Search</h6>
<ul>
  <li>Filter by <strong>Academic Year</strong>, <strong>Level</strong>, and optional <strong>Section</strong>, then click <strong>Load Students</strong>.</li>
  <li>The table displays Admission No, Roll No, <strong>Photo</strong> thumbnail, Name, <strong>House</strong> badge, Phone, Class, Gender, and quick links to <strong>Edit</strong> and <strong>Detail</strong>.</li>
</ul>
<h6>Add New Student (3-Step Wizard)</h6>
<ul>
  <li>Location: <strong>Student → Add New</strong> (<code>/admin/student/add</code>).</li>
  <li><strong>Step 1 (Admission):</strong> Select Academic Year, Level, Section, and Roll No (auto-suggested). Tick the lock checkbox next to a field to keep its value for bulk entry.</li>
  <li><strong>Step 2 (Student &amp; Family):</strong> Fill in student details, select a <strong>House</strong>, and upload a <strong>Student Photo</strong> (<code>photo</code>).</li>
  <li><strong>Step 3 (Optional &amp; Documents):</strong> Upload supporting documents, medical/BPL info, and previous school records, then click Save.</li>
</ul>
<h6>Edit, Detail &amp; Mass Add</h6>
<ul>
  <li><strong>Edit:</strong> Update any student field, change their House, upload a new photo, or tick <em>Remove</em> to clear the existing photo.</li>
  <li><strong>Detail:</strong> View full student profile, photo, house badge, registration history, and uploaded documents.</li>
  <li><strong>Mass Add:</strong> Grid entry for creating multiple students in one class/section at once with automatic roll number assignment.</li>
</ul>
HTML,
            ],

            'houses' => [
                'title' => 'House System',
                'icon' => 'flag',
                'keywords' => 'house system color motto captain assign student',
                'html' => <<<'HTML'
<p>Location: sidebar → <strong>Student → Houses</strong> (<code>/admin/house</code>).</p>
<ul>
  <li><strong>Add House:</strong> Enter House Name (e.g. Red House, Sagarmatha), optional Code, pick a <strong>Color</strong>, Motto, House Captain, and Active status.</li>
  <li><strong>Edit / Delete:</strong> Click <strong>Edit</strong> to update details or <strong>Delete</strong> to remove a house (assigned students are safely unassigned without being deleted).</li>
  <li><strong>Assigning Students:</strong> Assign a student's house from <strong>Student → Add New</strong> or <strong>Student → Edit</strong>. House badges and colors appear automatically in the student list, student detail page, and ID Card Generator.</li>
</ul>
HTML,
            ],

            'id-cards' => [
                'title' => 'ID Card Generator (Designer & PDF Export)',
                'icon' => 'badge',
                'keywords' => 'id card generator template drag drop canva pdf export print placeholder house badge',
                'html' => <<<'HTML'
<p>Location: sidebar → <strong>Student → ID Card Generator</strong> (<code>/admin/id-cards</code>).</p>
<h6>Canva-Style Template Designer</h6>
<ul>
  <li><strong>Templates:</strong> Choose an existing template, or click <strong>+ Portrait</strong> / <strong>+ Landscape</strong> to start from a CR80 preset (54mm × 85.6mm).</li>
  <li><strong>Elements &amp; Placeholders (Left Panel):</strong> Click or drag elements onto the card: <em>Student Photo</em>, <em>Student Name</em>, <em>Admission No</em>, <em>Roll No</em>, <em>Class &amp; Section</em>, <em>Academic Year</em>, <em>House Badge (Auto Color)</em>, <em>DOB</em>, <em>Phone</em>, <em>Father/Guardian Name</em>, <em>Address</em>, <em>School Name</em>, <em>Custom Text</em>, <em>Rectangle/Banner</em>, or upload a <em>Logo/Stamp</em>.</li>
  <li><strong>Canvas Editing:</strong> Drag elements to reposition, drag the bottom-right handle to resize, use Arrow keys to nudge (hold Shift for 5px), and press Delete to remove.</li>
  <li><strong>Inspector (Right Panel):</strong> Customize template name, orientation, background color/image, and selected element coordinates, size, font size, weight, alignment, colors, border radius, and layer order (Front/Back).</li>
  <li>Click <strong>Save Template</strong> to persist changes. Toggle <strong>Sample Data Preview</strong> to preview placeholders with realistic sample data.</li>
</ul>
<h6>Batch Generation &amp; PDF Export</h6>
<ul>
  <li>Filter students by <strong>Academic Year</strong>, <strong>Level</strong>, <strong>Section</strong>, <strong>House</strong>, or search term, then click <strong>Load Students</strong>.</li>
  <li>Select/deselect individual students and inspect the live card grid preview.</li>
  <li>Click <strong>Download PDF</strong> for a multi-card A4 PDF file, or <strong>Print / Save as PDF</strong> to open the exact-millimeter print layout.</li>
</ul>
HTML,
            ],

            'school-attendance' => [
                'title' => 'School Attendance, Teachers & Holidays',
                'icon' => 'event_available',
                'keywords' => 'student attendance teacher attendance teachers classes holidays report calendar ad bs',
                'html' => <<<'HTML'
<p>Location: sidebar → <strong>School Attendance</strong> group (enabled when <code>school=true</code> in <code>.env</code>).</p>
<ul>
  <li><strong>Student Attendance:</strong> Select date (AD or BS), Academic Year, Level, and Section to mark Present/Absent/Late for students.</li>
  <li><strong>Teacher Attendance:</strong> Mark daily attendance for teachers separately from student attendance.</li>
  <li><strong>Teachers &amp; Classes:</strong> Create teacher accounts (<code>role=3</code>) and assign them to specific Academic Years, Levels, and Sections.</li>
  <li><strong>Holidays:</strong> Mark school holidays by date; they are displayed as labels on attendance screens.</li>
  <li><strong>Attendance Report:</strong> View class-wise and student-wise attendance summaries and export CSV reports.</li>
</ul>
HTML,
            ],

            'exams-assessments' => [
                'title' => 'Exams & Assessments',
                'icon' => 'assignment',
                'keywords' => 'exam subject partial marks assessment grade',
                'html' => <<<'HTML'
<p>Locations: sidebar → <strong>School → Assessments</strong> (<code>/admin/assessment</code>) and <strong>Exam</strong> (<code>/admin/exam</code>).</p>
<ul>
  <li><strong>Assessments:</strong> Manage personal, social, and academic performance assessment rubrics and points.</li>
  <li><strong>Exams:</strong> Create exams per Academic Year, configure <strong>Exam Subjects</strong> (full marks, pass marks, credit hours, partials), and enter student marks.</li>
</ul>
HTML,
            ],

            'billing' => [
                'title' => 'Billing & Fee Management',
                'icon' => 'account_balance_wallet',
                'keywords' => 'billing fee structure discount scheme generate dues payment receipt ledger defaulter',
                'html' => <<<'HTML'
<p>Location: sidebar → <strong>Billing</strong> group (enabled when <code>billing=true</code> in <code>.env</code>).</p>
<ul>
  <li><strong>Billing Dashboard:</strong> Overview of invoiced amounts, collections, and dues.</li>
  <li><strong>Fee Structures:</strong> Define grade-level fee heads and amounts per Academic Year.</li>
  <li><strong>Discount Schemes &amp; Student Discounts:</strong> Create percentage/fixed discount schemes and assign them to students.</li>
  <li><strong>Generate Dues:</strong> Idempotently generate monthly, term, or one-time invoices for a class.</li>
  <li><strong>Payments / Receipts:</strong> Record payments (FIFO allocation across unpaid invoices, handles overpay credit) and print receipts.</li>
  <li><strong>Student Ledger &amp; Defaulters:</strong> Inspect individual student fee ledgers and list students with overdue balances.</li>
</ul>
HTML,
            ],

            'accounting' => [
                'title' => 'Accounting & Document Vault',
                'icon' => 'calculate',
                'keywords' => 'accounting chart of accounts parties voucher trial balance ledger income expenditure balance sheet vat tds goswara fixed assets document vault fiscal year',
                'html' => <<<'HTML'
<p>Location: sidebar → <strong>Accounting</strong> group (enabled when <code>accounting=true</code> in <code>.env</code>).</p>
<ul>
  <li><strong>Chart of Accounts &amp; Parties:</strong> Manage Asset, Liability, Income, and Expense accounts along with Vendors/Parties.</li>
  <li><strong>Vouchers &amp; New Voucher:</strong> Create balanced double-entry vouchers with Nepali fiscal-year numbering, or reverse posted vouchers.</li>
  <li><strong>Reports &amp; Statements:</strong> Trial Balance, Account Ledger, Income &amp; Expenditure, Balance Sheet, Receipts &amp; Payments, Day Book, Party Statement, VAT &amp; TDS, and Goswara Register.</li>
  <li><strong>Fixed Assets &amp; Fiscal Year Closing:</strong> Track depreciable assets and lock/carry forward closed fiscal years.</li>
  <li><strong>Document Vault:</strong> Store private ZIP/document archives securely outside the public web root.</li>
</ul>
HTML,
            ],

            'hr-settings' => [
                'title' => 'HR Employees & School Settings',
                'icon' => 'settings',
                'keywords' => 'employee hr level section academic year caste religion category',
                'html' => <<<'HTML'
<p>Locations: sidebar → <strong>School → HR</strong> and <strong>School → Settings</strong>.</p>
<ul>
  <li><strong>Employees:</strong> Add, edit, and remove staff/employee records.</li>
  <li><strong>Level &amp; Sections:</strong> Configure classes/programs and their sections/semesters.</li>
  <li><strong>Academic Years:</strong> Manage academic years, active status, and admission open flags.</li>
  <li><strong>Caste, Religions &amp; Categories:</strong> Maintain master lookup lists used in student admission forms.</li>
</ul>
HTML,
            ],

            'mcp-server' => [
                'title' => 'Token-Gated MCP Server & API Tokens',
                'icon' => 'vpn_key',
                'keywords' => 'mcp token bearer api automation cursor claude tools sidebar',
                'html' => <<<'HTML'
<p>Location: sidebar → <strong>MCP Tokens</strong> (<code>/admin/mcp-tokens</code>). Endpoint: <code>POST /mcp</code>.</p>
<h6>Creating &amp; Managing Tokens</h6>
<ul>
  <li>Enter a <strong>Token Name</strong>, optional expiry in days, and allowed tools (<code>*</code> for full admin access, or a comma-separated list of tool names).</li>
  <li>Copy the generated <code>mcp_...</code> Bearer token immediately—it is hashed (SHA-256) in the database and shown only once.</li>
  <li>Use <strong>Revoke / Activate</strong> or <strong>Delete</strong> to disable access at any time.</li>
</ul>
<h6>Connecting an MCP Client</h6>
<ul>
  <li>Send JSON-RPC 2.0 requests (<code>initialize</code>, <code>tools/list</code>, <code>tools/call</code>) to <code>/mcp</code> with header <code>Authorization: Bearer &lt;token&gt;</code>.</li>
  <li>Requests without a valid, active, non-expired admin token receive <code>401 Unauthorized</code>.</li>
</ul>
<h6>Available MCP Tools</h6>
<ul>
  <li>Covers all admin capabilities: <code>admin_dashboard</code>, <code>admin_profile</code>, <code>students</code>, <code>houses</code>, <code>id_cards</code>, <code>student_attendance</code>, <code>teacher_attendance</code>, <code>teachers_and_classes</code>, <code>courses</code>, <code>holidays</code>, <code>attendance_report</code>, <code>assessments</code>, <code>exams</code>, <code>employees</code>, <code>levels_and_sections</code>, <code>academic_years</code>, <code>castes</code>, <code>religions</code>, <code>categories</code>, all <strong>Billing</strong> tools (<code>billing_*</code>), all <strong>Accounting</strong> tools (<code>accounting_*</code>), <strong>Website</strong> tools (<code>website_*</code>, <code>setting_*</code>), and <code>mcp_tokens</code>.</li>
  <li>Every sidebar page type in <code>\App\Data::pageTypes</code> has its own dedicated tool: <code>page_dept</code>, <code>page_about</code>, <code>page_news</code>, <code>page_fac</code>, <code>page_fau</code>, <code>page_not</code>, <code>page_career</code>, <code>page_msg</code>, <code>page_ach</code>, <code>page_alumni</code>, <code>page_prog</code>, <code>page_club</code>, and <code>page_custom</code>.</li>
</ul>
HTML,
            ],
        ];

        return $sections;
    }

    public function index(Request $request)
    {
        $sections = $this->sections();
        $search = trim((string) $request->query('search', ''));

        if ($search !== '') {
            $needle = strtolower($search);
            $sections = array_filter($sections, function ($section, $key) use ($needle) {
                $haystack = strtolower($key . ' ' . $section['title'] . ' ' . $section['keywords'] . ' ' . strip_tags($section['html']));

                return str_contains($haystack, $needle);
            }, ARRAY_FILTER_USE_BOTH);
        }

        return view('admin.manual.index', compact('sections', 'search'));
    }

    public function show(string $section)
    {
        $sections = $this->sections();

        abort_unless(isset($sections[$section]), 404);

        $data = $sections[$section];
        $keys = array_keys($sections);
        $idx = array_search($section, $keys, true);

        $prev = $idx > 0 ? ['key' => $keys[$idx - 1], 'title' => $sections[$keys[$idx - 1]]['title']] : null;
        $next = $idx < count($keys) - 1 ? ['key' => $keys[$idx + 1], 'title' => $sections[$keys[$idx + 1]]['title']] : null;

        return view('admin.manual.show', compact('data', 'section', 'sections', 'prev', 'next'));
    }
}
