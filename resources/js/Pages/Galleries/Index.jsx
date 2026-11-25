import { Link, router, useForm } from '@inertiajs/react';
import Layout from '../Shared/Layout';
import { Plus, Pencil, Trash2 } from 'lucide-react';

export default function Index({ galleries = [] }) {
    const { data, setData, post, processing, reset } = useForm({ title: '', description: '' });

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/admin/galleries', { onSuccess: () => reset() });
    };

    const handleDelete = (g) => {
        if (confirm(`Delete gallery "${g.title}"?`)) {
            router.delete(`/admin/galleries/${g.id}`);
        }
    };

    return (
        <Layout title="Image Galleries">
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <form onSubmit={handleSubmit} className="bg-white rounded-xl border border-stone-200 p-6 space-y-4 h-fit">
                    <h3 className="font-semibold text-stone-900">Create Gallery</h3>
                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">Title *</label>
                        <input
                            type="text"
                            value={data.title}
                            onChange={(e) => setData('title', e.target.value)}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                            required
                        />
                    </div>
                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">Description</label>
                        <textarea
                            rows="2"
                            value={data.description}
                            onChange={(e) => setData('description', e.target.value)}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                        />
                    </div>
                    <button
                        type="submit"
                        disabled={processing}
                        className="w-full inline-flex items-center justify-center gap-2 bg-amber-600 hover:bg-amber-700 text-white py-2 rounded-lg text-sm font-medium"
                    >
                        <Plus className="w-4 h-4" />
                        <span>Create Gallery</span>
                    </button>
                </form>

                <div className="lg:col-span-2 bg-white rounded-xl border border-stone-200 overflow-hidden">
                    <table className="w-full text-left text-sm">
                        <thead className="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
                            <tr>
                                <th className="px-4 py-3">Gallery</th>
                                <th className="px-4 py-3">Images</th>
                                <th className="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-stone-100">
                            {galleries.map((g) => (
                                <tr key={g.id}>
                                    <td className="px-4 py-3 font-medium text-stone-900">{g.title}</td>
                                    <td className="px-4 py-3 text-stone-600">{g.media_count ?? 0}</td>
                                    <td className="px-4 py-3 text-right">
                                        <div className="inline-flex gap-2">
                                            <Link href={`/admin/galleries/${g.id}/edit`} className="p-1.5 rounded-lg border border-stone-200 text-stone-600 hover:bg-stone-100">
                                                <Pencil className="w-4 h-4" />
                                            </Link>
                                            <button type="button" onClick={() => handleDelete(g)} className="p-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50">
                                                <Trash2 className="w-4 h-4" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </Layout>
    );
}
