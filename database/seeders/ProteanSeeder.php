<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\SectionItem;
use App\Models\Website;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ProteanSeeder extends Seeder
{
    public function run(): void
    {
        // Clean slate — safe to re-run
        SectionItem::query()->delete();
        PageSection::query()->delete();
        MenuItem::query()->delete();
        Menu::query()->delete();
        Page::query()->delete();

        // ── Website ──────────────────────────────────────────────────────────
        Website::updateOrCreate(['id' => 1], [
            'name'   => 'Protean Zambia',
            'status' => 'active',
            'theme_settings' => [
                'primary_color'   => '#dc2626',
                'secondary_color' => '#111827',
                'accent_color'    => '#f59e0b',
                'font_heading'    => 'Inter',
                'font_body'       => 'Inter',
                'header_style'    => 'light',
                'footer_style'    => 'dark',
                'button_style'    => 'rounded',
                'section_spacing' => 'normal',
                'animations'      => true,
                'custom_css'      => '',
                'show_topbar'     => true,
            ],
            'seo_defaults' => [
                'default_title'       => 'Protean Zambia — Technology & Digital Content Solutions',
                'default_description' => 'Protean Zambia combines local and international expertise to deliver powerful, locally relevant technology and digital content solutions.',
                'footer_tagline'      => 'Turning ideas into high-performing solutions that work in your real world.',
            ],
            'contact_info' => [
                'address'   => 'Lusaka, Zambia',
                'phone'     => '+260 211 000 000',
                'email'     => 'info@protean.co.zm',
                'facebook'  => 'https://facebook.com/proteanzambia',
                'linkedin'  => 'https://linkedin.com/company/proteanzambia',
                'twitter'   => '',
                'instagram' => '',
                'youtube'   => '',
            ],
        ]);

        // ── L1: Landing page ─────────────────────────────────────────────────
        $l1 = $this->page(null, 'Protean', 'home', 1, 'landing', 1);

        // ── L2: Division pages ───────────────────────────────────────────────
        $corporate   = $this->page($l1->id, 'Corporate',   'corporate',   2, 'page', 1);
        $communities = $this->page($l1->id, 'Communities', 'communities', 2, 'page', 2);
        $academy     = $this->page($l1->id, 'Academy',     'academy',     2, 'page', 3);
        $cpd         = $this->page($l1->id, 'CPD',         'cpd',         2, 'page', 4);
        $library     = $this->page($l1->id, 'Library',     'library',     2, 'page', 5);
        $nomos       = $this->page($l1->id, 'Nomos',       'nomos',       2, 'page', 6);
        $works       = $this->page($l1->id, 'Works',       'works',       2, 'page', 7);
        $innovate    = $this->page($l1->id, 'Innovate',    'innovate',    2, 'page', 8);

        // ── L3: Corporate sub-pages ──────────────────────────────────────────
        $team      = $this->page($corporate->id, 'Team',      'team',      3, 'gallery', 1);
        $clients   = $this->page($corporate->id, 'Clients',   'clients',   3, 'gallery', 2);
        $partners  = $this->page($corporate->id, 'Partners',  'partners',  3, 'gallery', 3);
        $invest    = $this->page($corporate->id, 'Invest',    'invest',    3, 'gallery', 4);
        $franchise = $this->page($corporate->id, 'Franchise', 'franchise', 3, 'gallery', 5);
        $resources = $this->page($corporate->id, 'Resources', 'resources', 3, 'gallery', 6);

        // ── Contact page ─────────────────────────────────────────────────────
        $contact = $this->page($l1->id, 'Contact', 'contact', 2, 'page', 9);

        // ── Populate sections ────────────────────────────────────────────────
        $this->buildL1($l1, $corporate, $communities, $academy, $cpd, $library, $nomos, $works, $innovate);
        $this->buildCorporate($corporate, $team, $clients, $partners, $invest, $franchise, $resources);
        $this->buildCommunities($communities);
        $this->buildAcademy($academy);
        $this->buildCpd($cpd);
        $this->buildNomos($nomos);
        $this->buildWorks($works);
        $this->buildInnovate($innovate);

        $this->buildTeam($team);
        $this->buildClients($clients);
        $this->buildPartners($partners);
        $this->buildInvest($invest);
        $this->buildFranchise($franchise);
        $this->buildResources($resources);
        $this->buildContact($contact);

        // ── Menus ─────────────────────────────────────────────────────────────
        $this->buildNavMenu([
            ['label' => 'Home',        'page' => $l1],
            ['label' => 'Corporate',   'page' => $corporate, 'children' => [
                ['label' => 'Team',      'page' => $team,      'url' => '/corporate/team'],
                ['label' => 'Clients',   'page' => $clients,   'url' => '/corporate/clients'],
                ['label' => 'Partners',  'page' => $partners,  'url' => '/corporate/partners'],
                ['label' => 'Franchise', 'page' => $franchise, 'url' => '/corporate/franchise'],
                ['label' => 'Resources', 'page' => $resources, 'url' => '/corporate/resources'],
            ]],
            ['label' => 'Communities', 'page' => $communities],
            ['label' => 'Academy',     'page' => $academy],
            ['label' => 'CPD',         'page' => $cpd],
            ['label' => 'Library',     'page' => $library],
            ['label' => 'Nomos',       'page' => $nomos],
            ['label' => 'Works',       'page' => $works],
            ['label' => 'Innovate',    'page' => $innovate],
            ['label' => 'Contact',     'page' => $contact],
        ]);

        $this->buildFooterMenu([
            ['label' => 'Home',        'page' => $l1],
            ['label' => 'Corporate',   'page' => $corporate],
            ['label' => 'Communities', 'page' => $communities],
            ['label' => 'Academy',     'page' => $academy],
            ['label' => 'Nomos',       'page' => $nomos],
            ['label' => 'Franchise',   'page' => $franchise],
            ['label' => 'Resources',   'page' => $resources],
            ['label' => 'Contact',     'page' => $contact],
        ]);
    }

    // ── L1 Landing ────────────────────────────────────────────────────────────

    private function buildL1(Page $l1, Page ...$divisions): void
    {
        [$corporate, $communities, $academy, $cpd, $library, $nomos, $works, $innovate] = $divisions;

        // Carousel (up to 3 slides)
        $carousel = $this->section($l1, 'carousel', null, null, ['autoplay' => true, 'delay' => 5000], 1);
        $this->item($carousel, ['title' => 'Powerful Solutions for a Digital Zambia',   'subtitle' => 'Welcome to Protean', 'body' => 'We combine local and international expertise to deliver technology and digital content solutions that work in your real world.', 'button_label' => 'Explore Our Platforms', 'external_url' => '/' . $corporate->slug], 1);
        $this->item($carousel, ['title' => 'Cloud Platforms Built for Africa',          'subtitle' => 'Ready to Deploy',   'body' => 'From community management to legal ERPs, our cloud products are purpose-built for the African market.', 'button_label' => 'View All Platforms', 'external_url' => '/' . $communities->slug], 2);
        $this->item($carousel, ['title' => 'Learning Experiences That Transform',       'subtitle' => 'Protean Academy',   'body' => 'Delivering digital curricula across primary, secondary, tertiary and professional education environments.', 'button_label' => 'Discover Academy', 'external_url' => '/' . $academy->slug], 3);

        // 8 division flip cards
        $cards = $this->section($l1, 'flip_cards', 'Our Platforms & Services', 'What We Do', ['columns' => 4, 'card_height' => 'h-72'], 2);

        $divisionData = [
            [$corporate,   'Corporate',   'Our company',       'We are a proudly Zambian company, combining local and international expertise to deliver powerful, locally relevant technology and digital content solutions.',                                                                                   'GO L2 — Corporate'],
            [$communities, 'Communities', 'Community platform','Our cloud-based Community Management System empowers businesses, regulators and associations to seamlessly engage their employees, stakeholders and members through integrated digital services.',                                            'GO L2 — Communities'],
            [$academy,     'Academy',     'Learning platform', 'Our cloud-based Learning Experience System delivers digital curricula across primary, secondary and tertiary education, enabling institutions to service both on-campus and remote students in a modern connected environment.',               'GO L2 — Academy'],
            [$cpd,         'CPD',         'Professional dev',  'Our curated collection of self-paced Continuous Professional Development courses, developed with leading universities and professional training providers, enabling individuals to upskill flexibly through high quality video-based experiences.','GO L2 — CPD'],
            [$library,     'Library',     'Content library',   'Our curated digital content library provides organisations and individuals with access to a rich catalogue of educational and professional resources.',                                                                                          'GO L2 — Library'],
            [$nomos,       'Nomos',       'Legal ERP',         'Our cloud-based Enterprise Resource Platform, purpose-built for Law Firms, streamlining operations, service delivery, costing and financial controls, seamlessly integrating with third-party accounting platforms.',                          'GO L2 — Nomos'],
            [$works,       'Works',       'Agency ERP',        'Our cloud-based Enterprise Resource Platform, purpose-built for Advertising Agencies, streamlining operations, service delivery, costing and financial controls, seamlessly integrating with third-party accounting platforms.',               'GO L2 — Works'],
            [$innovate,    'Innovate',    'Bespoke dev',       'Our bespoke system and promotional website development services are tailored to each client\'s needs, supported by reliable hosting, ongoing technical support and continuous evolution options.',                                              'GO L2 — Innovate'],
        ];

        foreach ($divisionData as $i => [$page, $title, $subtitle, $back, $btnLabel]) {
            $this->item($cards, [
                'title'         => $title,
                'subtitle'      => $subtitle,
                'popup_content' => $back,
                'popup_type'    => 'text',
                'button_label'  => $btnLabel,
                'external_url'  => '/' . $page->slug,
            ], $i + 1);
        }

        // Stats bar
        $stats = $this->section($l1, 'stats', null, null, ['dark' => false], 3);
        $this->item($stats, ['title' => '20+',  'subtitle' => 'Clients Served',  'body' => 'Companies that trust our platforms'], 1);
        $this->item($stats, ['title' => '8',    'subtitle' => 'Cloud Platforms', 'body' => 'Purpose-built digital solutions'],    2);
        $this->item($stats, ['title' => '3',    'subtitle' => 'Countries',       'body' => 'Across Southern Africa'],              3);
        $this->item($stats, ['title' => '100+', 'subtitle' => 'Professionals',   'body' => 'Deployed through our platforms'],      4);

        // Company intro text
        $intro = $this->section($l1, 'text_content', null, null, ['layout' => 'centered'], 4);
        $this->item($intro, [
            'body'         => "We are a proudly Zambian company, combining local and international expertise to deliver powerful, locally relevant, technology and digital content solutions.\n\nWe help businesses, schools, universities, regulators and associations adapt, scale, and thrive in a rapidly evolving digital world through custom software, ready-to-deploy cloud products, digital content solutions and exceptional support services.\n\nBy blending global standards with deep local understanding, Protean turns ideas into high-performing solutions that work in your real world.",
            'button_label' => 'Ready to work smarter? Explore our platforms',
            'external_url' => '/' . $corporate->slug,
        ], 1);

        // CTA banner
        $cta = $this->section($l1, 'cta', 'Ready to Transform Your Digital Presence?', "Let's Talk", [], 5);
        $this->item($cta, ['body' => "Let's explore how Protean can help your organisation adapt, grow, and thrive in the digital era.", 'button_label' => 'Get In Touch', 'external_url' => '/contact'], 1);
        $this->item($cta, ['button_label' => 'Explore Platforms', 'external_url' => '/corporate'], 2);

        // Contact section
        $homeContact = $this->section($l1, 'contact', 'Get In Touch', 'Contact Us', [], 6);
        $this->item($homeContact, ['body' => "We'd love to hear from you. Whether you're looking to explore a partnership, discuss a project, or simply learn more about what we do — reach out and let's talk."], 1);
    }

    // ── L2 Corporate ──────────────────────────────────────────────────────────

    private function buildCorporate(Page $page, Page $team, Page $clients, Page $partners, Page $invest, Page $franchise, Page $resources): void
    {
        // Same carousel re-used
        $carousel = $this->section($page, 'carousel', null, null, ['autoplay' => true, 'delay' => 5000], 1);
        $this->item($carousel, ['title' => 'About Protean Zambia', 'subtitle' => 'Our Story', 'body' => 'Headquartered in Lusaka, Zambia, staffed by a dedicated team of experienced technical developers, content development specialists, support experts, and sales professionals based across Zambia and the European Union.'], 1);

        // Company description
        $intro = $this->section($page, 'two_column', 'About Protean', 'Who We Are', ['bg_color' => 'white'], 2);
        $this->item($intro, ['title' => 'Image placeholder', 'body' => ''], 1);
        $this->item($intro, [
            'body'         => "Protean is headquartered in Lusaka, Zambia, staffed by a dedicated team of experienced technical developers, content development specialists, support experts, and sales professionals based across Zambia and the European Union.\n\nBacked by a strong network of technology partners and business management experts, we combine global standards with deep local insights to deliver exceptional services and support.\n\nThough a young company, Protean brings an experienced soul — rooted in a clear understanding of Zambia's unique needs and driven to build solutions that truly work in its context.",
            'button_label' => 'Meet Our Team',
            'external_url' => '/' . $team->slug,
        ], 2);

        // 6 flip cards pointing to L3 sub-pages
        $cards = $this->section($page, 'flip_cards', 'Explore Corporate', 'Our Divisions', ['columns' => 3, 'card_height' => 'h-64'], 3);

        $subPages = [
            [$team,      'Team',      'Our people',     'Our Management Team brings together deep industry experience and cross-regional expertise — learn more about the people driving our vision.'],
            [$clients,   'Clients',   'Who we serve',   'Our Clients include businesses, educational institutions, regulators and associations — learn more about who we work with and the impact we create together.'],
            [$partners,  'Partners',  'Our network',    'Our network of local and global Partners and Suppliers enables us to deliver high quality and locally relevant solutions — learn more about who we work with.'],
            [$invest,    'Invest',    'Opportunities',  'Our investment opportunities offer a pathway to engage with our growing, forward-thinking company — learn more and explore how you can get involved.'],
            [$franchise, 'Franchise', 'Grow with us',   'Our franchise opportunities empower you to grow locally using our proven platforms, expertise and support network — explore how you can be part of our expansion.'],
            [$resources, 'Resources', 'Gallery & docs', 'Our gallery and resource bank showcases our activities and commitment to knowledge sharing — explore more and stay connected with what we\'re building.'],
        ];

        foreach ($subPages as $i => [$subPage, $title, $subtitle, $back]) {
            $this->item($cards, [
                'title'         => $title,
                'subtitle'      => $subtitle,
                'popup_content' => $back,
                'popup_type'    => 'text',
                'button_label'  => 'GO L3 — ' . $title,
                'external_url'  => '/corporate/' . $subPage->slug,
            ], $i + 1);
        }
    }

    // ── L2 Division pages ─────────────────────────────────────────────────────

    private function buildCommunities(Page $page): void
    {
        $c = $this->section($page, 'carousel', null, null, [], 1);
        $this->item($c, ['title' => 'Protean Communities', 'subtitle' => 'Community Platform', 'body' => 'Cloud-based Community Management System for businesses, regulators and associations.', 'button_label' => 'Learn More'], 1);

        $s = $this->section($page, 'text_content', 'Protean Communities', 'Community Management System', [], 2);
        $this->item($s, ['body' => "Our cloud-based Community Management System empowers businesses, regulators and associations to seamlessly engage their employees, stakeholders and members through integrated digital services and cost-effective content solutions.\n\nDesigned specifically for the African market, Communities brings your network together in one powerful, easy-to-manage platform.", 'button_label' => 'Request a Demo', 'external_url' => '/contact'], 1);
    }

    private function buildAcademy(Page $page): void
    {
        $c = $this->section($page, 'carousel', null, null, [], 1);
        $this->item($c, ['title' => 'Protean Academy', 'subtitle' => 'Learning Experience System', 'body' => 'Delivering digital curricula across primary, secondary, tertiary and professional education.', 'button_label' => 'Explore Academy'], 1);

        $s = $this->section($page, 'text_content', 'Protean Academy', 'Learning Experience System', [], 2);
        $this->item($s, ['body' => "Our cloud-based Learning Experience System is designed to deliver digital curricula across primary, secondary and tertiary education, enabling institutions to seamlessly service both on-campus and remote students in a modern, connected, learning environment.\n\nFrom content creation to student management, Academy delivers everything your institution needs in one integrated platform.", 'button_label' => 'Request a Demo', 'external_url' => '/contact'], 1);
    }

    private function buildCpd(Page $page): void
    {
        $c = $this->section($page, 'carousel', null, null, [], 1);
        $this->item($c, ['title' => 'Protean CPD', 'subtitle' => 'Continuous Professional Development', 'body' => 'Self-paced CPD courses developed with leading universities and professional training providers.', 'button_label' => 'Browse Courses'], 1);

        $s = $this->section($page, 'text_content', 'Protean CPD', 'Continuous Professional Development', [], 2);
        $this->item($s, ['body' => "Our curated collection of self-paced Continuous Professional Development courses, developed with leading universities and professional training providers, enabling individuals to upskill flexibly through high-quality, video-based learning experiences.\n\nEarn recognised CPD points while learning at your own pace, from any device, anywhere.", 'button_label' => 'Browse Courses', 'external_url' => '/corporate/resources'], 1);
    }

    private function buildNomos(Page $page): void
    {
        $c = $this->section($page, 'carousel', null, null, [], 1);
        $this->item($c, ['title' => 'Protean Nomos', 'subtitle' => 'Legal Practice Management', 'body' => 'Cloud-based ERP purpose-built for Law Firms.', 'button_label' => 'Learn More'], 1);

        $s = $this->section($page, 'text_content', 'Protean Nomos', 'Legal Practice ERP', [], 2);
        $this->item($s, ['body' => "Our cloud-based Enterprise Resource Platform, purpose-built for Law Firms, streamlining operations, service delivery, costing and financial controls, seamlessly integrating with third-party accounting platforms to deliver a complete solution.\n\nFrom matter management and time recording to billing and compliance, Nomos gives your firm everything it needs to operate efficiently.", 'button_label' => 'Request a Demo', 'external_url' => '/contact'], 1);
    }

    private function buildWorks(Page $page): void
    {
        $c = $this->section($page, 'carousel', null, null, [], 1);
        $this->item($c, ['title' => 'Protean Works', 'subtitle' => 'Agency Management Platform', 'body' => 'Cloud-based ERP purpose-built for Advertising Agencies.', 'button_label' => 'Learn More'], 1);

        $s = $this->section($page, 'text_content', 'Protean Works', 'Agency ERP', [], 2);
        $this->item($s, ['body' => "Our cloud-based Enterprise Resource Platform, purpose-built for Advertising Agencies, streamlining operations, service delivery, costing and financial controls, seamlessly integrating with third-party accounting platforms to deliver a complete solution.\n\nManage campaigns, track time, control costs and invoice clients — all in one connected platform.", 'button_label' => 'Request a Demo', 'external_url' => '/contact'], 1);
    }

    private function buildInnovate(Page $page): void
    {
        $c = $this->section($page, 'carousel', null, null, [], 1);
        $this->item($c, ['title' => 'Protean Innovate', 'subtitle' => 'Bespoke Development', 'body' => 'Custom software and promotional website development tailored to your needs.', 'button_label' => 'Start a Project'], 1);

        $s = $this->section($page, 'text_content', 'Protean Innovate', 'Bespoke Development', [], 2);
        $this->item($s, ['body' => "Our bespoke system and promotional website development services are tailored to each client's needs, supported by reliable hosting, ongoing technical support and continuous evolution options to ensure long-term performance and relevance.\n\nFrom a simple marketing site to a complex enterprise system, our team brings the technical depth and creative thinking to deliver.", 'button_label' => 'Start a Conversation', 'external_url' => '/corporate'], 1);
    }

    // ── L3 Gallery pages ──────────────────────────────────────────────────────

    private function buildTeam(Page $page): void
    {
        $s = $this->section($page, 'gallery', null, null, ['columns' => 5], 1);

        $members = [
            ['Andreas',  'CEO — CCO',                     "Andreas is the Chief Executive and Chief Commercial Officer of Protean Zambia. With over 20 years of experience across technology and business development in Africa and Europe, Andreas leads the company's strategic vision and commercial growth.", 'text'],
            ['Paul',     'COO — CPO',                     "Paul serves as Chief Operations Officer and Chief Product Officer, overseeing the day-to-day operations of Protean and driving the product roadmap across all platforms. His background spans operational management and product development.", 'text'],
            ['Andrew',   'CTO',                           "Andrew is the Chief Technology Officer at Protean Zambia, leading the technology strategy and engineering teams. With deep expertise in software architecture and digital transformation, Andrew ensures Protean's platforms remain cutting-edge.", 'text'],
            ['Kate',     'CFO',                           "Kate is the Chief Financial Officer of Protean Zambia, responsible for financial strategy, reporting and governance. Her expertise in capital markets and financial management ensures the company maintains strong financial discipline.", 'text'],
            ['Malumbo',  'Sales Executive',               "Malumbo leads sales and business development across Zambia, building relationships with clients and partners that drive Protean's commercial growth. His deep knowledge of the local market is a key competitive advantage.", 'text'],
            ['Jason',    'Client Experience Executive',   "Jason is responsible for client experience and success across all Protean products and services. He works closely with clients to ensure satisfaction, adoption and long-term value from their Protean investment.", 'text'],
            ['Nkozy',    'Developer',                     "Nkozy is a core member of Protean's engineering team, contributing to the development and maintenance of Protean's cloud platforms. His technical skills and attention to detail ensure high-quality code delivery.", 'text'],
            ['Mainsa',   'Admin & HR Executive',          "Mainsa manages the administrative and human resources functions at Protean, ensuring smooth internal operations and a great working environment for the team.", 'text'],
            ['Greg',     'Content Manager',               "Greg oversees content strategy and production at Protean, managing the creation of digital learning materials, platform content and marketing communications.", 'text'],
            ['Elena',    'Content Developer',             "Elena develops high-quality digital content for Protean's learning platforms and client projects, bringing creativity and instructional design expertise to every piece she produces.", 'text'],
        ];

        foreach ($members as $i => [$name, $role, $bio, $popupType]) {
            $this->item($s, [
                'title'         => $name,
                'subtitle'      => $role,
                'popup_type'    => $popupType,
                'popup_content' => "<h3 class=\"font-bold text-lg mb-1\">{$name}</h3><p class=\"text-red-600 text-sm font-medium mb-3\">{$role}</p><p class=\"text-gray-700 leading-relaxed\">{$bio}</p>",
            ], $i + 1);
        }
    }

    private function buildClients(Page $page): void
    {
        $s = $this->section($page, 'gallery', null, null, ['columns' => 5], 1);

        $clients = [
            ['LAZ',            'Law Association of Zambia',  'LAZ is the professional body for legal practitioners in Zambia. Protean provides LAZ with its Communities platform for member management and its Academy platform for delivering CPD programmes to legal professionals.'],
            ['2NT7',           '2NT7',                       '2NT7 is a leading Zambian media and advertising agency. Protean partners with 2NT7 on content production and digital marketing services.'],
            ['Proflight',      'Proflight Zambia',           'Proflight Zambia is one of the country\'s leading regional airlines. Protean supports Proflight with digital solutions tailored to their operational needs.'],
            ['ZCAS',           'ZCAS University',            'ZCAS University is one of Zambia\'s leading universities. Protean works with ZCAS to deliver digital learning solutions through the Academy platform.'],
            ['D&D Properties', 'D&D Properties',             'D&D Properties is a leading property development and management company in Zambia. Protean provides digital solutions to support their operations.'],
            ['LMPCS',          'LMPCS',                      'LMPCS is a professional services organisation working with Protean on digital transformation and community management solutions.'],
            ['Nkwazi',         'Nkwazi',                     'Nkwazi is a valued Protean client, benefiting from our technology and consulting services.'],
        ];

        foreach ($clients as $i => [$name, $fullName, $desc]) {
            $this->item($s, [
                'title'         => $name,
                'subtitle'      => $fullName,
                'popup_type'    => 'text',
                'popup_content' => "<h3 class=\"font-bold text-lg mb-1\">{$fullName}</h3><p class=\"text-gray-700 leading-relaxed mt-2\">{$desc}</p>",
            ], $i + 1);
        }
    }

    private function buildPartners(Page $page): void
    {
        $s = $this->section($page, 'gallery', null, null, ['columns' => 5], 1);

        $partners = [
            ['Nkwazi',    'Nkwazi',              'Nkwazi is a strategic local partner supporting Protean in delivering solutions across key sectors in Zambia.'],
            ['CL8',       'Cloud Layer 8',        'Cloud Layer 8 is Protean\'s cloud infrastructure partner, providing the hosting and infrastructure backbone for Protean\'s platform products.'],
            ['2NT7',      '2NT7',                 '2NT7 is both a client and strategic partner, collaborating with Protean on media and digital content projects.'],
            ['Adlab',     'Adlab',                'Adlab is Protean\'s creative and design partner, responsible for brand identity, visual design and marketing materials.'],
            ['ZCAS',      'ZCAS University',      'ZCAS University partners with Protean on the development and delivery of accredited CPD content on the Protean CPD platform.'],
            ['Michael',   'Michael Hadjinestoras','Michael is a strategic advisor and partner to Protean, bringing extensive experience in technology, business development and the European market.'],
            ['Vimeo',     'Vimeo',                'Vimeo is Protean\'s video hosting and streaming partner, powering the video content delivery across the Academy and CPD platforms.'],
            ['HeyGen',    'HeyGen',               'HeyGen is Protean\'s AI video generation partner, enabling the production of scalable, high-quality digital learning content.'],
        ];

        foreach ($partners as $i => [$name, $fullName, $desc]) {
            $this->item($s, [
                'title'         => $name,
                'subtitle'      => $fullName,
                'popup_type'    => 'text',
                'popup_content' => "<h3 class=\"font-bold text-lg mb-1\">{$fullName}</h3><p class=\"text-gray-700 leading-relaxed mt-2\">{$desc}</p>",
            ], $i + 1);
        }
    }

    private function buildInvest(Page $page): void
    {
        $s = $this->section($page, 'gallery', null, null, ['columns' => 5], 1);
        $this->item($s, [
            'title'         => 'Capital Raise Q3 2026',
            'subtitle'      => 'Investment Opportunity',
            'popup_type'    => 'text',
            'popup_content' => '<h3 class="font-bold text-lg mb-2">Capital Raise — Q3 2026</h3><p class="text-gray-700 leading-relaxed">Protean Zambia is preparing for a capital raise in Q3 2026 to fund the next phase of platform development and regional expansion. If you are interested in learning more about this opportunity, please contact us at <a href="mailto:invest@protean.co.zm" class="text-red-600 hover:underline">invest@protean.co.zm</a>.</p>',
        ], 1);
    }

    private function buildFranchise(Page $page): void
    {
        $s = $this->section($page, 'gallery', null, null, ['columns' => 5], 1);

        $countries = [
            ['Botswana',     'Franchise Opportunity — Botswana',     'Botswana is an active territory in the Protean franchise network. Contact us to learn more about the opportunity in this market.'],
            ['DRC',          'Franchise Opportunity — DRC',          'The Democratic Republic of Congo represents a significant growth market for Protean\'s platforms and solutions.'],
            ['Eswatini',     'Franchise Opportunity — Eswatini',     'Eswatini is part of the Protean franchise network, with active operations and growth opportunities in this market.'],
            ['Kenya',        'Franchise Opportunity — Kenya',        'Kenya is one of Protean\'s key expansion markets, with significant demand for digital education and community management platforms.'],
            ['Malawi',       'Franchise Opportunity — Malawi',       'Malawi is an active franchise territory. Contact us to explore how you can bring Protean\'s platforms to this market.'],
            ['Namibia',      'Franchise Opportunity — Namibia',      'Namibia presents excellent opportunities for Protean\'s legal ERP (Nomos) and community management solutions.'],
            ['Rwanda',       'Franchise Opportunity — Rwanda',       'Rwanda\'s fast-growing digital economy makes it an ideal market for Protean\'s education and technology platforms.'],
            ['South Africa', 'Franchise Opportunity — South Africa', 'South Africa is a priority market for Protean, with significant opportunities across all platform product lines.'],
            ['Tanzania',     'Franchise Opportunity — Tanzania',     'Tanzania is part of the Protean regional expansion, with a franchise opportunity available for the right partner.'],
            ['Zimbabwe',     'Franchise Opportunity — Zimbabwe',     'Zimbabwe is an active Protean franchise territory, with strong demand for education and community management solutions.'],
        ];

        foreach ($countries as $i => [$name, $title, $desc]) {
            $this->item($s, [
                'title'         => $name,
                'subtitle'      => 'Franchise Opportunity',
                'popup_type'    => 'text',
                'popup_content' => "<h3 class=\"font-bold text-lg mb-2\">{$title}</h3><p class=\"text-gray-700 leading-relaxed\">{$desc}</p><p class=\"mt-3 text-sm text-gray-500\">Contact us at <a href=\"mailto:franchise@protean.co.zm\" class=\"text-red-600 hover:underline\">franchise@protean.co.zm</a> to find out more.</p>",
            ], $i + 1);
        }
    }

    private function buildResources(Page $page): void
    {
        $s = $this->section($page, 'gallery', null, null, ['columns' => 5], 1);

        $items = [
            ['TechTrends Expo 2025',        'Event Photos',         'image', null, 'Photos from the TechTrends Expo 2025, where Protean showcased its latest platform developments.'],
            ['LAZ Summer School 2025',      'Event Photos',         'image', null, 'Photo gallery from the Law Association of Zambia Summer School 2025, delivered using the Protean Academy platform.'],
            ['LAZ AGM 2025',                'Event Photos',         'image', null, 'Photos from the Law Association of Zambia Annual General Meeting 2025.'],
            ['LAZ AGM 2025 — Highlights',   'Event Video',          'video', null, 'Highlights video from the Law Association of Zambia AGM 2025.'],
            ['Protean Platform Overview',   'Introduction Video',   'video', null, 'A short video introduction to the Protean platform suite and what we offer.'],
        ];

        foreach ($items as $i => [$title, $subtitle, $popupType, $videoUrl, $desc]) {
            $this->item($s, [
                'title'         => $title,
                'subtitle'      => $subtitle,
                'popup_type'    => $popupType,
                'video_url'     => $videoUrl,
                'popup_content' => "<h3 class=\"font-bold text-lg mb-2\">{$title}</h3><p class=\"text-sm text-gray-500 mb-2\">{$subtitle}</p><p class=\"text-gray-700\">{$desc}</p>",
            ], $i + 1);
        }
    }

    // ── L2 Contact ───────────────────────────────────────────────────────────

    private function buildContact(Page $page): void
    {
        $section = $this->section($page, 'contact', 'Get In Touch', 'Contact Us', [], 1);
        $this->item($section, [
            'body' => "We'd love to hear from you. Whether you're looking to explore a partnership, discuss a project, or simply learn more about what we do — reach out and let's talk.",
        ], 1);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function page(?int $parentId, string $title, string $slug, int $level, string $template, int $sort): Page
    {
        return Page::create([
            'parent_page_id' => $parentId,
            'title'          => $title,
            'slug'           => $slug,
            'page_level'     => $level,
            'template_type'  => $template,
            'status'         => 'published',
            'published_at'   => Carbon::now()->subDay(),
            'sort_order'     => $sort,
            'seo_title'      => $title . ' — Protean Zambia',
        ]);
    }

    private function section(Page $page, string $type, ?string $title, ?string $subtitle, array $settings, int $sort): PageSection
    {
        return PageSection::create([
            'page_id'      => $page->id,
            'section_type' => $type,
            'title'        => $title,
            'subtitle'     => $subtitle,
            'settings'     => $settings,
            'sort_order'   => $sort,
            'status'       => 'active',
        ]);
    }

    private function item(PageSection $section, array $data, int $sort): SectionItem
    {
        return SectionItem::create(array_merge($data, [
            'page_section_id' => $section->id,
            'sort_order'      => $sort,
            'status'          => 'active',
        ]));
    }

    private function buildNavMenu(array $items): void
    {
        $menu = Menu::create(['title' => 'Main Navigation', 'location' => 'main', 'status' => 'active']);
        foreach ($items as $i => $def) {
            $parent = MenuItem::create([
                'menu_id'    => $menu->id,
                'page_id'    => $def['page']->id,
                'parent_id'  => null,
                'label'      => $def['label'],
                'url'        => $def['url'] ?? null,
                'target'     => '_self',
                'sort_order' => $i + 1,
                'status'     => 'active',
            ]);
            foreach ($def['children'] ?? [] as $j => $child) {
                MenuItem::create([
                    'menu_id'    => $menu->id,
                    'page_id'    => $child['page']->id,
                    'parent_id'  => $parent->id,
                    'label'      => $child['label'],
                    'url'        => $child['url'] ?? null,
                    'target'     => '_self',
                    'sort_order' => $j + 1,
                    'status'     => 'active',
                ]);
            }
        }
    }

    private function buildFooterMenu(array $items): void
    {
        $menu = Menu::create(['title' => 'Footer Links', 'location' => 'footer', 'status' => 'active']);
        foreach ($items as $i => $def) {
            MenuItem::create([
                'menu_id'    => $menu->id,
                'page_id'    => $def['page']->id,
                'parent_id'  => null,
                'label'      => $def['label'],
                'url'        => null,
                'target'     => '_self',
                'sort_order' => $i + 1,
                'status'     => 'active',
            ]);
        }
    }
}
