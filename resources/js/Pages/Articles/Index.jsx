import { Link, router } from '@inertiajs/react';
import Layout from '../Shared/Layout';
import { Plus, Pencil, Trash2, BookOpen } from 'lucide-react';

export default function Index({ articles }) {
    const rows = articles?.data || [];

    const handleDelete = (item) => {
        if (confirm(`Delete article "${item.title}"?`)) {
            router.delete(`/admin/articles/${item.id}`);
        }
    };

    return (
        <Layout title="Journal & Travel Stories">
            <div className="flex items-center justify-between mb-6">
                <div>
                    <h2 className="text-xl font-bold text-stone-900">Journal / Travel Stories</h2>
                    <p className="text-sm text-stone-500">Editorial articles, travel tips, and cultural stories.</p>
                </div>
                <Link
                    href="/admin/articles/create"
                    className="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-sm font-medium"
                >
                    <Plus className="w-4 h-4" />
                    <span>Write Article</span>
                </Link>
            </div>

            <div className="bg-white rounded-xl border border-stone-200 overflow-hidden">
                <table className="w-full text-left text-sm">
                    <thead className="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
                        <tr>
                            <th className="px-4 py-3">Article</th>
                            <th className="px-4 py-3">Category</th>
                            <th className="px-4 py-3">Status</th>
                            <th className="px-4 py-3">Views</th>
                            <th className="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-stone-100">
                        {rows.length === 0 ? (
                            <tr>
                                <td colSpan="5" className="px-4 py-8 text-center text-stone-400">
                                    No journal articles yet.
                                </td>
                            </tr>
                        ) : (
                            rows.map((item) => (
                                <tr key={item.id} className="hover:bg-stone-50/70">
                                    <td className="px-4 py-3 flex items-center gap-3">
                                        {item.featured_image ? (
                                            <img src={item.featured_image} alt={item.title} className="w-10 h-10 rounded-lg object-cover" />
                                        ) : (
                                            <div className="w-10 h-10 rounded-lg bg-stone-100 flex items-center justify-center">
                                                <BookOpen className="w-4 h-4 text-stone-400" />
                                            </div>
                                        )}
                                        <div>
                                            <div className="font-medium text-stone-900">{item.title}</div>
                                            <div className="text-xs text-stone-500">/{item.slug}</div>
                                        </div>
                                    </td>
                                    <td className="px-4 py-3 text-stone-600">{item.category?.name || '—'}</td>
                                    <td className="px-4 py-3">
                                        <span className={`px-2.5 py-0.5 rounded-full text-xs font-medium capitalize ${
                                            item.status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'
                                        }`}>
                                            {item.status}
                                        </span>
                                    </td>
                                    <td className="px-4 py-3 text-stone-600">{item.view_count ?? 0}</td>
                                    <td className="px-4 py-3 text-right">
                                        <div className="inline-flex gap-2">
                                            <Link href={`/admin/articles/${item.id}/edit`} className="p-1.5 rounded-lg border border-stone-200 text-stone-600 hover:bg-stone-100">
                                                <Pencil className="w-4 h-4" />
                                            </Link>
                                            <button type="button" onClick={() => handleDelete(item)} className="p-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50">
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
        </Layout>
    );
}
