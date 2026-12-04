import { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import Layout from '../Shared/Layout';
import { Plus, Search, Pencil, Trash2, Star, MapPin, RefreshCw, Award } from 'lucide-react';
import { useT } from '../../hooks/useT';

export default function Index({ destinations, filters = {}, regions = [] }) {
    const { t } = useT();
    const [search, setSearch] = useState(filters.search || '');
    const [region, setRegion] = useState(filters.region || '');
    const [status, setStatus] = useState(filters.status || '');
    const [recommended, setRecommended] = useState(Boolean(filters.recommended));

    const applyFilters = (e) => {
        e.preventDefault();
        router.get('/admin/destinations', { search, region, status, recommended: recommended ? 1 : '' }, { preserveState: true });
    };

    const handleDelete = (item) => {
        if (confirm(`Delete destination "${item.name}"?`)) {
            router.delete(`/admin/destinations/${item.id}`);
        }
    };

    const handleSyncRating = (item) => {
        router.post(`/admin/destinations/${item.id}/sync-rating`, {}, { preserveScroll: true });
    };

    const rows = destinations?.data || [];

    return (
        <Layout title={t('admin.nav.destinations', 'Destinations')}>
            <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h2 className="text-xl font-bold text-slate-900">{t('admin.nav.destinations', 'Destinations')}</h2>
                    <p className="text-xs sm:text-sm text-slate-500">Manage curated places, ratings, recommendations, location details, and translations.</p>
                </div>
                <Link
                    href="/admin/destinations/create"
                    className="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#8B5E3C] hover:bg-[#704A2F] text-white text-xs font-bold uppercase tracking-wider transition-colors"
                >
                    <Plus className="w-4 h-4" />
                    <span>{t('admin.dashboard.new_dest', 'New Destination')}</span>
                </Link>
            </div>

            <form onSubmit={applyFilters} className="bg-white rounded-2xl border border-slate-100 shadow-xs p-4 mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <div className="relative">
                    <Search className="w-4 h-4 text-slate-400 absolute left-3.5 top-3" />
                    <input
                        type="text"
                        placeholder={t('admin.common.search', 'Search') + '...'}
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        className="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:border-[#8B5E3C]"
                    />
                </div>
                <select
                    value={region}
                    onChange={(e) => setRegion(e.target.value)}
                    className="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm"
                >
                    <option value="">{t('index.all_regions', 'All Regions')}</option>
                    {regions.map((r) => (
                        <option key={r} value={r}>{r}</option>
                    ))}
                </select>
                <select
                    value={status}
                    onChange={(e) => setStatus(e.target.value)}
                    className="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm"
                >
                    <option value="">{t('admin.common.status', 'Status')}</option>
                    <option value="published">{t('admin.common.published', 'Published')}</option>
                    <option value="draft">{t('admin.common.draft', 'Draft')}</option>
                </select>
                <label className="flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold text-slate-700 cursor-pointer">
                    <input
                        type="checkbox"
                        checked={recommended}
                        onChange={(e) => setRecommended(e.target.checked)}
                        className="rounded text-[#8B5E3C]"
                    />
                    <span>&#9733; {t('admin.common.recommended', 'Recommended')}</span>
                </label>
                <button type="submit" className="bg-[#0A0A0A] text-white rounded-xl px-4 py-2 text-xs font-bold uppercase tracking-wider hover:bg-[#8B5E3C] transition-colors cursor-pointer">
                    {t('admin.common.filter', 'Filter')}
                </button>
            </form>

            <div className="bg-white rounded-2xl border border-slate-100 shadow-xs overflow-hidden">
                <div className="overflow-x-auto">
                    <table className="w-full text-left text-sm">
                        <thead className="bg-slate-50 border-b border-slate-100 text-[11px] uppercase tracking-wider text-slate-500">
                            <tr>
                                <th className="px-4 py-3.5">{t('admin.nav.destinations', 'Destination')}</th>
                                <th className="px-4 py-3.5">Region</th>
                                <th className="px-4 py-3.5">{t('admin.common.rating', 'Rating')}</th>
                                <th className="px-4 py-3.5">{t('admin.common.status', 'Status')}</th>
                                <th className="px-4 py-3.5">Views</th>
                                <th className="px-4 py-3.5 text-right">{t('admin.common.actions', 'Actions')}</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100">
                            {rows.length === 0 ? (
                                <tr>
                                    <td colSpan="6" className="px-4 py-8 text-center text-slate-400">
                                        {t('index.no_results', 'No destinations found.')}
                                    </td>
                                </tr>
                            ) : (
                                rows.map((item) => (
                                    <tr key={item.id} className="hover:bg-slate-50/70">
                                        <td className="px-4 py-3.5">
                                            <div className="flex items-center gap-3">
                                                {item.featured_image ? (
                                                    <img
                                                        src={item.featured_image}
                                                        alt={item.name}
                                                        className="w-11 h-11 rounded-xl object-cover bg-slate-100 shrink-0"
                                                    />
                                                ) : (
                                                    <div className="w-11 h-11 rounded-xl bg-slate-100 flex items-center justify-center shrink-0">
                                                        <MapPin className="w-4 h-4 text-slate-400" />
                                                    </div>
                                                )}
                                                <div>
                                                    <div className="font-semibold text-slate-900 flex items-center gap-1.5">
                                                        {item.name}
                                                        {item.is_recommended && (
                                                            <span className="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full bg-[#8B5E3C]/10 text-[#8B5E3C] text-[10px] font-bold">
                                                                <Award className="w-3 h-3" /> {t('admin.common.recommended', 'Recommended')}
                                                            </span>
                                                        )}
                                                    </div>
                                                    <div className="text-xs text-slate-400">/{item.slug}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td className="px-4 py-3.5 text-slate-600 text-xs font-medium">{item.region || '—'}</td>
                                        <td className="px-4 py-3.5">
                                            <div className="inline-flex items-center gap-1 text-xs font-bold text-slate-800">
                                                <Star className="w-3.5 h-3.5 text-amber-400 fill-amber-400" />
                                                <span>{Number(item.rating || 4.8).toFixed(1)}</span>
                                                <span className="text-slate-400 font-normal">({item.review_count || 0})</span>
                                            </div>
                                            <div className="text-[10px] text-slate-400">{item.rating_source || 'Google Maps'}</div>
                                        </td>
                                        <td className="px-4 py-3.5">
                                            <span
                                                className={`inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize ${
                                                    item.status === 'published'
                                                        ? 'bg-emerald-50 text-emerald-700'
                                                        : 'bg-amber-50 text-amber-700'
                                                }`}
                                            >
                                                {item.status}
                                            </span>
                                        </td>
                                        <td className="px-4 py-3.5 text-slate-600 text-xs">{item.view_count ?? 0}</td>
                                        <td className="px-4 py-3.5 text-right">
                                            <div className="inline-flex items-center gap-1.5">
                                                <button
                                                    type="button"
                                                    onClick={() => handleSyncRating(item)}
                                                    className="p-1.5 rounded-xl border border-slate-200 text-slate-600 hover:border-[#8B5E3C] hover:text-[#8B5E3C] cursor-pointer"
                                                    title={t('admin.common.sync_rating', 'Sync Google Rating')}
                                                >
                                                    <RefreshCw className="w-3.5 h-3.5" />
                                                </button>
                                                <Link
                                                    href={`/admin/destinations/${item.id}/edit`}
                                                    className="p-1.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100"
                                                    title={t('admin.common.edit', 'Edit')}
                                                >
                                                    <Pencil className="w-3.5 h-3.5" />
                                                </Link>
                                                <button
                                                    type="button"
                                                    onClick={() => handleDelete(item)}
                                                    className="p-1.5 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 cursor-pointer"
                                                    title={t('admin.common.delete', 'Delete')}
                                                >
                                                    <Trash2 className="w-3.5 h-3.5" />
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </Layout>
    );
}
