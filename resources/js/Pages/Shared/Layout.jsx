import { useState } from 'react';
import { Head, Link, router, usePage } from '@inertiajs/react';
import {
    LayoutDashboard,
    MapPin,
    Sparkles,
    BookOpen,
    FolderTree,
    Tags,
    Image as ImageIcon,
    Images,
    FileText,
    Menu as MenuIcon,
    LayoutTemplate,
    SearchCheck,
    Activity,
    Settings,
    Users,
    ExternalLink,
    LogOut,
    X,
    CheckCircle2,
    AlertCircle,
    Compass,
    Globe,
    ChevronDown,
} from 'lucide-react';
import { useT } from '../../hooks/useT';

const LOCALE_FLAGS = {
    en: '🇬🇧',
    nl: '🇳🇱',
    id: '🇮🇩',
    fr: '🇫🇷',
};

export default function Layout({ title = 'Admin', children }) {
    const { auth, flash } = usePage().props;
    const { t, locale, supported_locales } = useT();
    const currentUrl = typeof window !== 'undefined' ? window.location.pathname : '';
    const [sidebarOpen, setSidebarOpen] = useState(false);
    const [langOpen, setLangOpen] = useState(false);

    const navGroups = [
        {
            label: t('admin.nav.overview', 'Overview'),
            items: [
                { name: t('admin.nav.dashboard', 'Dashboard'), href: '/admin/dashboard', icon: LayoutDashboard },
            ],
        },
        {
            label: t('admin.nav.content', 'Content'),
            items: [
                { name: t('admin.nav.destinations', 'Destinations'), href: '/admin/destinations', icon: MapPin },
                { name: t('admin.nav.culture_arts', 'Culture & Arts'), href: '/admin/culture-arts', icon: Sparkles },
                { name: t('admin.nav.articles', 'Journal / Stories'), href: '/admin/articles', icon: BookOpen },
                { name: t('admin.nav.pages', 'Static Pages'), href: '/admin/pages', icon: FileText },
            ],
        },
        {
            label: t('admin.nav.taxonomy', 'Taxonomy & Media'),
            items: [
                { name: t('admin.nav.categories', 'Categories'), href: '/admin/categories', icon: FolderTree },
                { name: t('admin.nav.tags', 'Tags'), href: '/admin/tags', icon: Tags },
                { name: t('admin.nav.media', 'Media Library'), href: '/admin/media', icon: ImageIcon },
                { name: t('admin.nav.galleries', 'Galleries'), href: '/admin/galleries', icon: Images },
            ],
        },
        {
            label: t('admin.nav.growth', 'Site & Growth'),
            items: [
                { name: t('admin.nav.homepage', 'Homepage Sections'), href: '/admin/homepage-sections', icon: LayoutTemplate },
                { name: t('admin.nav.menus', 'Navigation Menus'), href: '/admin/menus', icon: MenuIcon },
                { name: t('admin.nav.seo', 'SEO & Redirects'), href: '/admin/seo', icon: SearchCheck },
                { name: t('admin.nav.activity', 'Activity & Revisions'), href: '/admin/activity-logs', icon: Activity },
                { name: t('admin.nav.settings', 'Website Settings'), href: '/admin/settings', icon: Settings },
                { name: t('admin.nav.users', 'Admins & Roles'), href: '/admin/users', icon: Users, superAdminOnly: true },
            ],
        },
    ];

    const handleLogout = (e) => {
        e.preventDefault();
        router.post('/admin/logout');
    };

    const switchLocale = (code) => {
        setLangOpen(false);
        window.location.href = `/lang/${code}`;
    };

    const user = auth?.user;
    const activeLang = supported_locales.find((l) => l.code === locale) || { code: 'en', label: 'English', short: 'EN' };

    return (
        <div className="min-h-screen bg-[#F8F9FA] text-slate-900 flex font-sans">
            <Head title={title} />

            {sidebarOpen && (
                <div
                    className="fixed inset-0 z-30 bg-black/60 backdrop-blur-xs lg:hidden"
                    onClick={() => setSidebarOpen(false)}
                />
            )}

            {/* Kobaligids Obsidian Sidebar */}
            <aside
                className={`fixed inset-y-0 left-0 z-40 w-64 bg-[#0A0A0A] text-white flex flex-col border-r border-white/5 transition-transform duration-200 lg:static lg:translate-x-0 ${
                    sidebarOpen ? 'translate-x-0' : '-translate-x-full'
                }`}
            >
                <div className="h-16 px-5 flex items-center justify-between border-b border-white/10">
                    <Link href="/admin/dashboard" className="flex items-center gap-3 group">
                        <span className="w-9 h-9 rounded-xl bg-gradient-to-br from-[#8B5E3C] to-[#5D3A1A] text-white flex items-center justify-center shadow-md">
                            <Compass className="w-4 h-4" />
                        </span>
                        <div>
                            <div className="text-sm font-extrabold tracking-tight italic text-white">
                                Koba<span className="text-[#A67B5B]">ligids</span>
                            </div>
                            <div className="text-[10px] uppercase tracking-[0.22em] text-white/45 font-semibold">
                                {t('admin.brand_sub', 'Editorial CMS')}
                            </div>
                        </div>
                    </Link>
                    <button
                        type="button"
                        onClick={() => setSidebarOpen(false)}
                        className="lg:hidden text-white/60 hover:text-white"
                    >
                        <X className="w-5 h-5" />
                    </button>
                </div>

                <nav className="flex-1 overflow-y-auto px-3 py-5 space-y-6">
                    {navGroups.map((group) => (
                        <div key={group.label}>
                            <div className="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.22em] text-white/35">
                                {group.label}
                            </div>
                            <div className="space-y-1">
                                {group.items
                                    .filter((item) => !item.superAdminOnly || user?.is_super_admin)
                                    .map((item) => {
                                        const Icon = item.icon;
                                        const active = currentUrl.startsWith(item.href);
                                        return (
                                            <Link
                                                key={item.href}
                                                href={item.href}
                                                className={`flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all ${
                                                    active
                                                        ? 'bg-[#8B5E3C] text-white shadow-lg shadow-[#8B5E3C]/20'
                                                        : 'text-white/65 hover:bg-white/5 hover:text-white'
                                                }`}
                                            >
                                                <Icon className="w-4 h-4 shrink-0" />
                                                <span>{item.name}</span>
                                            </Link>
                                        );
                                    })}
                            </div>
                        </div>
                    ))}
                </nav>

                <div className="p-4 border-t border-white/10">
                    <a
                        href="/"
                        target="_blank"
                        rel="noreferrer"
                        className="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold text-white/75 bg-white/5 hover:bg-[#8B5E3C] hover:text-white transition-all"
                    >
                        <span>{t('admin.view_public', 'View Public Website')}</span>
                        <ExternalLink className="w-3.5 h-3.5" />
                    </a>
                </div>
            </aside>

            {/* Main area */}
            <div className="flex-1 flex flex-col min-w-0">
                <header className="h-16 bg-white/90 backdrop-blur-md border-b border-slate-200/80 px-4 lg:px-8 flex items-center justify-between sticky top-0 z-20">
                    <div className="flex items-center gap-3">
                        <button
                            type="button"
                            onClick={() => setSidebarOpen(true)}
                            className="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100"
                        >
                            <MenuIcon className="w-5 h-5" />
                        </button>
                        <h1 className="text-base md:text-lg font-bold text-slate-900">{title}</h1>
                    </div>

                    <div className="flex items-center gap-3">
                        {/* Admin Language Switcher Dropdown */}
                        <div className="relative">
                            <button
                                type="button"
                                onClick={() => setLangOpen(!langOpen)}
                                className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-slate-200 bg-slate-50 hover:border-[#8B5E3C] text-xs font-semibold text-slate-700 transition-colors cursor-pointer"
                            >
                                <Globe className="w-3.5 h-3.5 text-[#8B5E3C]" />
                                <span>{LOCALE_FLAGS[activeLang.code] || ''} {activeLang.short}</span>
                                <ChevronDown className="w-3.5 h-3.5 text-slate-400" />
                            </button>

                            {langOpen && (
                                <div className="absolute right-0 mt-2 w-44 rounded-2xl bg-white shadow-xl border border-slate-100 py-1.5 z-50">
                                    {supported_locales.map((item) => (
                                        <button
                                            key={item.code}
                                            type="button"
                                            onClick={() => switchLocale(item.code)}
                                            className={`w-full flex items-center justify-between px-4 py-2 text-xs font-medium hover:bg-[#8B5E3C]/10 hover:text-[#8B5E3C] cursor-pointer ${
                                                locale === item.code ? 'bg-[#8B5E3C]/10 text-[#8B5E3C] font-bold' : 'text-slate-700'
                                            }`}
                                        >
                                            <span className="flex items-center gap-2">
                                                <span>{LOCALE_FLAGS[item.code] || ''}</span>
                                                <span>{item.label}</span>
                                            </span>
                                            <span className="text-[10px] opacity-60">{item.short}</span>
                                        </button>
                                    ))}
                                </div>
                            )}
                        </div>

                        {user && (
                            <div className="flex items-center gap-3 pl-2 border-l border-slate-200">
                                <div className="text-right hidden sm:block">
                                    <div className="text-xs font-bold text-slate-900">{user.name}</div>
                                    <div className="text-[10px] text-slate-400 uppercase tracking-wider font-semibold">
                                        {user.role?.replace('_', ' ')}
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    onClick={handleLogout}
                                    className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-900 hover:text-white hover:border-slate-900 transition-colors cursor-pointer"
                                >
                                    <LogOut className="w-3.5 h-3.5" />
                                    <span>{t('admin.logout', 'Logout')}</span>
                                </button>
                            </div>
                        )}
                    </div>
                </header>

                <main className="flex-1 p-4 lg:p-8 max-w-7xl w-full mx-auto">
                    {flash?.success && (
                        <div className="mb-6 flex items-center gap-2.5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                            <CheckCircle2 className="w-4 h-4 shrink-0 text-emerald-600" />
                            <span>{flash.success}</span>
                        </div>
                    )}
                    {flash?.error && (
                        <div className="mb-6 flex items-center gap-2.5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                            <AlertCircle className="w-4 h-4 shrink-0 text-rose-600" />
                            <span>{flash.error}</span>
                        </div>
                    )}
                    {flash?.info && (
                        <div className="mb-6 flex items-center gap-2.5 rounded-2xl border border-[#8B5E3C]/30 bg-[#8B5E3C]/10 px-4 py-3 text-sm text-[#5D3A1A]">
                            <AlertCircle className="w-4 h-4 shrink-0 text-[#8B5E3C]" />
                            <span>{flash.info}</span>
                        </div>
                    )}

                    {children}
                </main>
            </div>
        </div>
    );
}
