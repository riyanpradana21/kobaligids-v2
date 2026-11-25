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
} from 'lucide-react';

const navGroups = [
    {
        label: 'Overview',
        items: [
            { name: 'Dashboard', href: '/admin/dashboard', icon: LayoutDashboard },
        ],
    },
    {
        label: 'Content',
        items: [
            { name: 'Destinations', href: '/admin/destinations', icon: MapPin },
            { name: 'Culture & Arts', href: '/admin/culture-arts', icon: Sparkles },
            { name: 'Journal / Stories', href: '/admin/articles', icon: BookOpen },
            { name: 'Static Pages', href: '/admin/pages', icon: FileText },
        ],
    },
    {
        label: 'Taxonomy & Media',
        items: [
            { name: 'Categories', href: '/admin/categories', icon: FolderTree },
            { name: 'Tags', href: '/admin/tags', icon: Tags },
            { name: 'Media Library', href: '/admin/media', icon: ImageIcon },
            { name: 'Galleries', href: '/admin/galleries', icon: Images },
        ],
    },
    {
        label: 'Site & Growth',
        items: [
            { name: 'Homepage Sections', href: '/admin/homepage-sections', icon: LayoutTemplate },
            { name: 'Navigation Menus', href: '/admin/menus', icon: MenuIcon },
            { name: 'SEO & Redirects', href: '/admin/seo', icon: SearchCheck },
            { name: 'Activity & Revisions', href: '/admin/activity-logs', icon: Activity },
            { name: 'Website Settings', href: '/admin/settings', icon: Settings },
            { name: 'Admins & Roles', href: '/admin/users', icon: Users, superAdminOnly: true },
        ],
    },
];

export default function Layout({ title = 'Admin', children }) {
    const { auth, flash } = usePage().props;
    const currentUrl = typeof window !== 'undefined' ? window.location.pathname : '';
    const [sidebarOpen, setSidebarOpen] = useState(false);

    const handleLogout = (e) => {
        e.preventDefault();
        router.post('/admin/logout');
    };

    const user = auth?.user;

    return (
        <div className="min-h-screen bg-stone-50 text-stone-900 flex">
            <Head title={title} />

            {/* Mobile overlay */}
            {sidebarOpen && (
                <div
                    className="fixed inset-0 z-30 bg-stone-900/50 lg:hidden"
                    onClick={() => setSidebarOpen(false)}
                />
            )}

            {/* Sidebar */}
            <aside
                className={`fixed inset-y-0 left-0 z-40 w-64 bg-stone-900 text-stone-100 flex flex-col transition-transform duration-200 lg:static lg:translate-x-0 ${
                    sidebarOpen ? 'translate-x-0' : '-translate-x-full'
                }`}
            >
                <div className="h-16 px-5 flex items-center justify-between border-b border-stone-800">
                    <Link href="/admin/dashboard" className="flex items-center gap-2.5">
                        <span className="w-8 h-8 rounded-lg bg-amber-600 text-white font-bold flex items-center justify-center text-sm">
                            K
                        </span>
                        <div>
                            <div className="text-sm font-semibold tracking-wide text-white">Kobaligids</div>
                            <div className="text-[11px] text-stone-400">Editorial CMS</div>
                        </div>
                    </Link>
                    <button
                        type="button"
                        onClick={() => setSidebarOpen(false)}
                        className="lg:hidden text-stone-400 hover:text-white"
                    >
                        <X className="w-5 h-5" />
                    </button>
                </div>

                <nav className="flex-1 overflow-y-auto px-3 py-4 space-y-6">
                    {navGroups.map((group) => (
                        <div key={group.label}>
                            <div className="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-stone-500">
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
                                                className={`flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors ${
                                                    active
                                                        ? 'bg-amber-600 text-white'
                                                        : 'text-stone-300 hover:bg-stone-800 hover:text-white'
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

                <div className="p-4 border-t border-stone-800">
                    <a
                        href="/"
                        target="_blank"
                        rel="noreferrer"
                        className="flex items-center justify-between px-3 py-2 rounded-lg text-xs font-medium text-stone-300 bg-stone-800/70 hover:bg-stone-800 hover:text-white"
                    >
                        <span>View Public Website</span>
                        <ExternalLink className="w-3.5 h-3.5" />
                    </a>
                </div>
            </aside>

            {/* Main area */}
            <div className="flex-1 flex flex-col min-w-0">
                <header className="h-16 bg-white border-b border-stone-200 px-4 lg:px-8 flex items-center justify-between sticky top-0 z-20">
                    <div className="flex items-center gap-3">
                        <button
                            type="button"
                            onClick={() => setSidebarOpen(true)}
                            className="lg:hidden p-2 rounded-lg text-stone-600 hover:bg-stone-100"
                        >
                            <MenuIcon className="w-5 h-5" />
                        </button>
                        <h1 className="text-lg font-semibold text-stone-900">{title}</h1>
                    </div>

                    {user && (
                        <div className="flex items-center gap-4">
                            <div className="text-right hidden sm:block">
                                <div className="text-sm font-medium text-stone-900">{user.name}</div>
                                <div className="text-xs text-stone-500 capitalize">
                                    {user.role?.replace('_', ' ')}
                                </div>
                            </div>
                            <button
                                type="button"
                                onClick={handleLogout}
                                className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-stone-200 text-xs font-medium text-stone-700 hover:bg-stone-100"
                            >
                                <LogOut className="w-3.5 h-3.5" />
                                <span>Logout</span>
                            </button>
                        </div>
                    )}
                </header>

                <main className="flex-1 p-4 lg:p-8 max-w-7xl w-full mx-auto">
                    {flash?.success && (
                        <div className="mb-6 flex items-center gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                            <CheckCircle2 className="w-4 h-4 shrink-0 text-emerald-600" />
                            <span>{flash.success}</span>
                        </div>
                    )}
                    {flash?.error && (
                        <div className="mb-6 flex items-center gap-2.5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                            <AlertCircle className="w-4 h-4 shrink-0 text-rose-600" />
                            <span>{flash.error}</span>
                        </div>
                    )}
                    {flash?.info && (
                        <div className="mb-6 flex items-center gap-2.5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                            <AlertCircle className="w-4 h-4 shrink-0 text-amber-600" />
                            <span>{flash.info}</span>
                        </div>
                    )}

                    {children}
                </main>
            </div>
        </div>
    );
}
