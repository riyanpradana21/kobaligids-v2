import { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import Layout from '../Shared/Layout';
import { Plus, Search, Pencil, Trash2, Star, MapPin } from 'lucide-react';

export default function Index({ destinations, filters = {}, categories = [], regions = [] }) {
    const [search, setSearch] = useState(filters.search || '');
    const [region, setRegion] = useState(filters.region || '');
    const [status, setStatus] = useState(filters.status || '');

    const applyFilters = (e) => {
        e.preventDefault();
        router.get('/admin/destinations', { search, region, status }, { preserveState: true });
    };

    const handleDelete = (item) => {
        if (confirm(`Delete destination "${item.name}"?`)) {
            router.delete(`/admin/destinations/${item.id}`);
        }
    };

    const rows = destinations?.data || [];

    return (
        <Layout title="Destinations">
            <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h2 className="text-xl font-bold text-stone-900">Bali Destinations</h2>
                    <p className="text-sm text-stone-500">Manage curated places, coordinates, translations, and SEO.</p>
                </div>
                <Link
                    href="/admin/destinations/create"
                    className="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-sm font-medium"
                >
                    <Plus className="w-4 h-4" />
                    <span>Add Destination</span>
                </Link>
            </div>

            <form onSubmit={applyFilters} className="bg-white rounded-xl border border-stone-200 p-4 mb-6 grid grid-cols-1 sm:grid-cols-4 gap-3">
                <div className="relative">
                    <Search className="w-4 h-4 text-stone-400 absolute left-3 top-2.5" />
                    <input
                        type="text"
                        placeholder="Search name or region..."
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        className="w-full pl-9 pr-3 py-2 rounded-lg border border-stone-300 text-sm"
                    />
                </div>
                <select
                    value={region}
                    onChange={(e) => setRegion(e.target.value)}
                    className="rounded-lg border border-stone-300 px-3 py-2 text-sm"
                >
                    <option value="">All Regions</option>
                    {regions.map((r) => (
                        <option key={r} value={r}>{r}</option>
                    ))}
                </select>
                <select
                    value={status}
                    onChange={(e) => setStatus(e.target.value)}
                    className="rounded-lg border border-stone-300 px-3 py-2 text-sm"
                >
                    <option value="">All Statuses</option>
                    <option value="published">Published</option>
                    <option value="draft">Draft</option>
                </select>
                <button type="submit" className="bg-stone-900 text-white rounded-lg px-4 py-2 text-sm font-medium hover:bg-stone-800">
                    Filter
                </button>
            </form>

            <div className="bg-white rounded-xl border border-stone-200 overflow-hidden">
                <div className="overflow-x-auto">
                    <table className="w-full text-left text-sm">
                        <thead className="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
                            <tr>
                                <th className="px-4 py-3">Destination</th>
                                <th className="px-4 py-3">Region</th>
                                <th className="px-4 py-3">Category</th>
                                <th className="px-4 py-3">Status</th>
                                <th className="px-4 py-3">Views</th>
                                <th className="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-stone-100">
                            {rows.length === 0 ? (
                                <tr>
                                    <td colSpan="6" className="px-4 py-8 text-center text-stone-400">
                                        No destinations found.
                                    </td>
                                </tr>
                            ) : (
                                rows.map((item) => (
                                    <tr key={item.id} className="hover:bg-stone-50/70">
                                        <td className="px-4 py-3">
                                            <div className="flex items-center gap-3">
                                                {item.featured_image ? (
                                                    <img
                                                        src={item.featured_image}
                                                        alt={item.name}
                                                        className="w-11 h-11 rounded-lg object-cover bg-stone-100 shrink-0"
                                                    />
                                                ) : (
                                                    <div className="w-11 h-11 rounded-lg bg-stone-100 flex items-center justify-center shrink-0">
                                                        <MapPin className="w-4 h-4 text-stone-400" />
                                                    </div>
                                                )}
                                                <div>
                                                    <div className="font-medium text-stone-900 flex items-center gap-1.5">
                                                        {item.name}
                                                        {item.is_featured && <Star className="w-3.5 h-3.5 text-amber-500 fill-amber-500" />}
                                                    </div>
                                                    <div className="text-xs text-stone-500">/{item.slug}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td className="px-4 py-3 text-stone-600">{item.region || '—'}</td>
                                        <td className="px-4 py-3 text-stone-600">{item.category?.name || '—'}</td>
                                        <td className="px-4 py-3">
                                            <span
                                                className={`inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium capitalize ${
                                                    item.status === 'published'
                                                        ? 'bg-emerald-50 text-emerald-700'
                                                        : 'bg-amber-50 text-amber-700'
                                                }`}
                                            >
                                                {item.status}
                                            </span>
                                        </td>
                                        <td className="px-4 py-3 text-stone-600">{item.view_count ?? 0}</td>
                                        <td className="px-4 py-3 text-right">
                                            <div className="inline-flex items-center gap-2">
                                                <Link
                                                    href={`/admin/destinations/${item.id}/edit`}
                                                    className="p-1.5 rounded-lg border border-stone-200 text-stone-600 hover:bg-stone-100"
                                                    title="Edit"
                                                >
                                                    <Pencil className="w-4 h-4" />
                                                </Link>
                                                <button
                                                    type="button"
                                                    onClick={() => handleDelete(item)}
                                                    className="p-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50"
                                                    title="Delete"
                                                >
                                                    <Trash2 className="w-4 h-4" />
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
