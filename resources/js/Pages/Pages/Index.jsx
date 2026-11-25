import { Link, router } from '@inertiajs/react';
import Layout from '../Shared/Layout';
import { Plus, Pencil, Trash2 } from 'lucide-react';

export default function Index({ pages = [] }) {
    const handleDelete = (page) => {
        if (confirm(`Delete page "${page.title}"?`)) {
            router.delete(`/admin/pages/${page.id}`);
        }
    };

    return (
        <Layout title="Static Pages">
            <div className="flex items-center justify-between mb-6">
                <div>
                    <h2 className="text-xl font-bold text-stone-900">Static Pages</h2>
                    <p className="text-sm text-stone-500">Manage About, Contact, Privacy Policy, and custom pages.</p>
                </div>
                <Link
                    href="/admin/pages/create"
                    className="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-sm font-medium"
                >
                    <Plus className="w-4 h-4" />
                    <span>New Page</span>
                </Link>
            </div>

            <div className="bg-white rounded-xl border border-stone-200 overflow-hidden">
                <table className="w-full text-left text-sm">
                    <thead className="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
                        <tr>
                            <th className="px-4 py-3">Title</th>
                            <th className="px-4 py-3">Slug</th>
                            <th className="px-4 py-3">Status</th>
                            <th className="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-stone-100">
                        {pages.map((page) => (
                            <tr key={page.id} className="hover:bg-stone-50/70">
                                <td className="px-4 py-3 font-medium text-stone-900">{page.title}</td>
                                <td className="px-4 py-3 text-stone-500">/{page.slug}</td>
                                <td className="px-4 py-3">
                                    <span className={`px-2.5 py-0.5 rounded-full text-xs font-medium ${
                                        page.is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'
                                    }`}>
                                        {page.is_active ? 'Active' : 'Hidden'}
                                    </span>
                                </td>
                                <td className="px-4 py-3 text-right">
                                    <div className="inline-flex gap-2">
                                        <Link href={`/admin/pages/${page.id}/edit`} className="p-1.5 rounded-lg border border-stone-200 text-stone-600 hover:bg-stone-100">
                                            <Pencil className="w-4 h-4" />
                                        </Link>
                                        <button type="button" onClick={() => handleDelete(page)} className="p-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50">
                                            <Trash2 className="w-4 h-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </Layout>
    );
}
