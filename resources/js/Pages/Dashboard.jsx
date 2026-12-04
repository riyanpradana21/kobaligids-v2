import { Link } from '@inertiajs/react';
import Layout from './Shared/Layout';
import {
    MapPin,
    Sparkles,
    BookOpen,
    Image as ImageIcon,
    Eye,
    MessageCircle,
    FileCheck2,
    FileEdit,
    ArrowUpRight,
} from 'lucide-react';
import { useT } from '../hooks/useT';

export default function Dashboard({
    stats,
    popular_destinations = [],
    recent_activity = [],
    recent_content_updates = [],
}) {
    const { t } = useT();

    const cards = [
        { label: t('admin.dashboard.stat_dest', 'Destinations'), value: stats.total_destinations, icon: MapPin, color: 'text-[#8B5E3C] bg-[#8B5E3C]/10' },
        { label: t('admin.dashboard.stat_culture', 'Culture & Arts'), value: stats.total_culture, icon: Sparkles, color: 'text-emerald-600 bg-emerald-50' },
        { label: t('admin.dashboard.stat_articles', 'Journal Articles'), value: stats.total_articles, icon: BookOpen, color: 'text-sky-600 bg-sky-50' },
        { label: t('admin.dashboard.stat_media', 'Media Assets'), value: stats.total_media, icon: ImageIcon, color: 'text-purple-600 bg-purple-50' },
        { label: t('admin.dashboard.stat_published', 'Published Items'), value: stats.published_content, icon: FileCheck2, color: 'text-teal-600 bg-teal-50' },
        { label: t('admin.dashboard.stat_draft', 'Draft Items'), value: stats.draft_content, icon: FileEdit, color: 'text-slate-600 bg-slate-100' },
        { label: t('admin.dashboard.stat_views', 'Total Page Views'), value: stats.total_page_views, icon: Eye, color: 'text-indigo-600 bg-indigo-50' },
        { label: t('admin.dashboard.stat_wa', 'WhatsApp Clicks'), value: stats.whatsapp_clicks, icon: MessageCircle, color: 'text-green-600 bg-green-50' },
    ];

    return (
        <Layout title={t('admin.nav.dashboard', 'Dashboard')}>
            <div className="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 className="text-2xl font-bold text-slate-900">{t('admin.dashboard.title', 'Editorial Overview')}</h2>
                    <p className="text-xs sm:text-sm text-slate-500 mt-1">
                        {t('admin.dashboard.subtitle', 'Monitor Kobaligids tourism content, traveler recommendations, and WhatsApp inquiries.')}
                    </p>
                </div>
                <div className="flex flex-wrap gap-2">
                    <Link
                        href="/admin/destinations/create"
                        className="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#8B5E3C] hover:bg-[#704A2F] text-white text-xs font-bold uppercase tracking-wider transition-colors"
                    >
                        + {t('admin.dashboard.new_dest', 'New Destination')}
                    </Link>
                    <Link
                        href="/admin/culture-arts/create"
                        className="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white border border-slate-200 hover:border-[#8B5E3C] text-slate-700 text-xs font-bold uppercase tracking-wider transition-colors"
                    >
                        + {t('admin.dashboard.new_culture', 'New Culture & Art')}
                    </Link>
                </div>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                {cards.map((card) => {
                    const Icon = card.icon;
                    return (
                        <div key={card.label} className="bg-white rounded-2xl border border-slate-100 shadow-xs p-5 flex items-center justify-between hover:border-[#8B5E3C]/40 transition-colors">
                            <div>
                                <div className="text-[10px] font-bold text-slate-400 uppercase tracking-wider">{card.label}</div>
                                <div className="text-2xl font-bold text-slate-900 mt-1">{card.value}</div>
                            </div>
                            <div className={`w-11 h-11 rounded-2xl flex items-center justify-center ${card.color}`}>
                                <Icon className="w-5 h-5" />
                            </div>
                        </div>
                    );
                })}
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {/* Popular Destinations */}
                <div className="bg-white rounded-2xl border border-slate-100 shadow-xs p-6">
                    <div className="flex items-center justify-between mb-4">
                        <h3 className="font-bold text-slate-900">{t('admin.dashboard.popular', 'Popular Destinations')}</h3>
                        <Link href="/admin/destinations" className="text-xs font-semibold text-[#8B5E3C] hover:underline flex items-center gap-0.5">
                            {t('admin.dashboard.view_all', 'View all')} <ArrowUpRight className="w-3.5 h-3.5" />
                        </Link>
                    </div>
                    <div className="divide-y divide-slate-100">
                        {popular_destinations.length === 0 ? (
                            <p className="text-sm text-slate-400 py-4">—</p>
                        ) : (
                            popular_destinations.map((d) => (
                                <div key={d.id} className="py-3 flex items-center justify-between gap-3">
                                    <div>
                                        <div className="text-sm font-semibold text-slate-900">{d.name}</div>
                                        <div className="text-xs text-slate-500">{d.region}</div>
                                    </div>
                                    <span className="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-700">
                                        {d.view_count} views
                                    </span>
                                </div>
                            ))
                        )}
                    </div>
                </div>

                {/* Recent Content Updates */}
                <div className="bg-white rounded-2xl border border-slate-100 shadow-xs p-6">
                    <h3 className="font-bold text-slate-900 mb-4">{t('admin.dashboard.recent_updates', 'Recent Content Updates')}</h3>
                    <div className="divide-y divide-slate-100">
                        {recent_content_updates.length === 0 ? (
                            <p className="text-sm text-slate-400 py-4">—</p>
                        ) : (
                            recent_content_updates.map((c, idx) => (
                                <div key={`${c.type}-${c.id}-${idx}`} className="py-3 flex items-center justify-between gap-3">
                                    <div className="min-w-0">
                                        <div className="text-sm font-semibold text-slate-900 truncate">{c.title}</div>
                                        <div className="text-xs text-slate-500">{c.type} · {c.updated_at}</div>
                                    </div>
                                    <span
                                        className={`text-xs px-2.5 py-0.5 rounded-full font-semibold capitalize ${
                                            c.status === 'published'
                                                ? 'bg-emerald-50 text-emerald-700'
                                                : 'bg-amber-50 text-amber-700'
                                        }`}
                                    >
                                        {c.status}
                                    </span>
                                </div>
                            ))
                        )}
                    </div>
                </div>

                {/* Recent Admin Activity */}
                <div className="bg-white rounded-2xl border border-slate-100 shadow-xs p-6">
                    <div className="flex items-center justify-between mb-4">
                        <h3 className="font-bold text-slate-900">{t('admin.dashboard.recent_activity', 'Recent Admin Activity')}</h3>
                        <Link href="/admin/activity-logs" className="text-xs font-semibold text-[#8B5E3C] hover:underline flex items-center gap-0.5">
                            {t('admin.dashboard.view_all', 'View all')} <ArrowUpRight className="w-3.5 h-3.5" />
                        </Link>
                    </div>
                    <div className="divide-y divide-slate-100">
                        {recent_activity.length === 0 ? (
                            <p className="text-sm text-slate-400 py-4">—</p>
                        ) : (
                            recent_activity.map((log) => (
                                <div key={log.id} className="py-3">
                                    <div className="text-sm text-slate-800">
                                        <span className="font-semibold">{log.admin}</span>{' '}
                                        <span className="text-slate-500">{log.action}</span>{' '}
                                        <span className="font-semibold text-[#8B5E3C]">{log.model_type}</span>
                                    </div>
                                    <div className="text-xs text-slate-400 mt-0.5">{log.created_at}</div>
                                </div>
                            ))
                        )}
                    </div>
                </div>
            </div>
        </Layout>
    );
}
