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

export default function Dashboard({
    stats,
    popular_destinations = [],
    recent_activity = [],
    recent_content_updates = [],
    whatsapp_clicks_by_content = {},
}) {
    const cards = [
        { label: 'Destinations', value: stats.total_destinations, icon: MapPin, color: 'text-amber-600 bg-amber-50' },
        { label: 'Culture & Arts', value: stats.total_culture, icon: Sparkles, color: 'text-emerald-600 bg-emerald-50' },
        { label: 'Journal Articles', value: stats.total_articles, icon: BookOpen, color: 'text-sky-600 bg-sky-50' },
        { label: 'Media Assets', value: stats.total_media, icon: ImageIcon, color: 'text-purple-600 bg-purple-50' },
        { label: 'Published Items', value: stats.published_content, icon: FileCheck2, color: 'text-teal-600 bg-teal-50' },
        { label: 'Draft Items', value: stats.draft_content, icon: FileEdit, color: 'text-stone-600 bg-stone-100' },
        { label: 'Total Page Views', value: stats.total_page_views, icon: Eye, color: 'text-indigo-600 bg-indigo-50' },
        { label: 'WhatsApp Clicks', value: stats.whatsapp_clicks, icon: MessageCircle, color: 'text-green-600 bg-green-50' },
    ];

    return (
        <Layout title="Dashboard">
            <div className="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 className="text-2xl font-bold text-stone-900">Editorial Overview</h2>
                    <p className="text-sm text-stone-500 mt-1">
                        Monitor Kobaligids tourism content, visitor engagement, and WhatsApp inquiries.
                    </p>
                </div>
                <div className="flex flex-wrap gap-2">
                    <Link
                        href="/admin/destinations/create"
                        className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-sm font-medium"
                    >
                        + New Destination
                    </Link>
                    <Link
                        href="/admin/articles/create"
                        className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white border border-stone-200 hover:bg-stone-50 text-stone-700 text-sm font-medium"
                    >
                        + New Story
                    </Link>
                </div>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                {cards.map((card) => {
                    const Icon = card.icon;
                    return (
                        <div key={card.label} className="bg-white rounded-xl border border-stone-200 p-5 flex items-center justify-between">
                            <div>
                                <div className="text-xs font-medium text-stone-500 uppercase tracking-wider">{card.label}</div>
                                <div className="text-2xl font-bold text-stone-900 mt-1">{card.value}</div>
                            </div>
                            <div className={`w-11 h-11 rounded-xl flex items-center justify-center ${card.color}`}>
                                <Icon className="w-5 h-5" />
                            </div>
                        </div>
                    );
                })}
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {/* Popular Destinations */}
                <div className="bg-white rounded-xl border border-stone-200 p-6">
                    <div className="flex items-center justify-between mb-4">
                        <h3 className="font-semibold text-stone-900">Popular Destinations</h3>
                        <Link href="/admin/destinations" className="text-xs text-amber-600 hover:underline flex items-center gap-0.5">
                            View all <ArrowUpRight className="w-3.5 h-3.5" />
                        </Link>
                    </div>
                    <div className="divide-y divide-stone-100">
                        {popular_destinations.length === 0 ? (
                            <p className="text-sm text-stone-400 py-4">No destination views recorded yet.</p>
                        ) : (
                            popular_destinations.map((d) => (
                                <div key={d.id} className="py-3 flex items-center justify-between gap-3">
                                    <div>
                                        <div className="text-sm font-medium text-stone-900">{d.name}</div>
                                        <div className="text-xs text-stone-500">{d.region}</div>
                                    </div>
                                    <span className="text-xs font-semibold px-2.5 py-1 rounded-full bg-stone-100 text-stone-700">
                                        {d.view_count} views
                                    </span>
                                </div>
                            ))
                        )}
                    </div>
                </div>

                {/* Recent Content Updates */}
                <div className="bg-white rounded-xl border border-stone-200 p-6">
                    <h3 className="font-semibold text-stone-900 mb-4">Recent Content Updates</h3>
                    <div className="divide-y divide-stone-100">
                        {recent_content_updates.length === 0 ? (
                            <p className="text-sm text-stone-400 py-4">No recent updates.</p>
                        ) : (
                            recent_content_updates.map((c, idx) => (
                                <div key={`${c.type}-${c.id}-${idx}`} className="py-3 flex items-center justify-between gap-3">
                                    <div className="min-w-0">
                                        <div className="text-sm font-medium text-stone-900 truncate">{c.title}</div>
                                        <div className="text-xs text-stone-500">{c.type} · {c.updated_at}</div>
                                    </div>
                                    <span
                                        className={`text-xs px-2 py-0.5 rounded-full font-medium capitalize ${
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

                {/* Recent Activity & WhatsApp Breakdown */}
                <div className="bg-white rounded-xl border border-stone-200 p-6">
                    <div className="flex items-center justify-between mb-4">
                        <h3 className="font-semibold text-stone-900">Recent Audit Activity</h3>
                        <Link href="/admin/activity-logs" className="text-xs text-amber-600 hover:underline">
                            Logs
                        </Link>
                    </div>
                    <div className="space-y-3 mb-6">
                        {recent_activity.length === 0 ? (
                            <p className="text-sm text-stone-400">No activity logged yet.</p>
                        ) : (
                            recent_activity.slice(0, 5).map((log) => (
                                <div key={log.id} className="text-xs flex items-start justify-between gap-2 border-b border-stone-100 pb-2">
                                    <div>
                                        <span className="font-medium text-stone-800">{log.admin?.name || 'System'}</span>{' '}
                                        <span className="text-stone-600">{log.action}</span>{' '}
                                        <span className="font-medium text-stone-800">{log.model_type}</span>
                                    </div>
                                    <span className="text-stone-400 shrink-0">#{log.id}</span>
                                </div>
                            ))
                        )}
                    </div>

                    <h4 className="text-xs font-semibold uppercase tracking-wider text-stone-500 mb-2">
                        WhatsApp Clicks by Section
                    </h4>
                    <div className="space-y-1.5">
                        {Object.keys(whatsapp_clicks_by_content).length === 0 ? (
                            <p className="text-xs text-stone-400">No WhatsApp clicks tracked yet.</p>
                        ) : (
                            Object.entries(whatsapp_clicks_by_content).map(([type, count]) => (
                                <div key={type} className="flex justify-between text-xs">
                                    <span className="text-stone-600 capitalize">{type || 'general'}</span>
                                    <span className="font-semibold text-stone-900">{count}</span>
                                </div>
                            ))
                        )}
                    </div>
                </div>
            </div>
        </Layout>
    );
}
