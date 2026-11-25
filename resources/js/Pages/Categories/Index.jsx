import { router, useForm } from '@inertiajs/react';
import Layout from '../Shared/Layout';
import { Trash2, Plus } from 'lucide-react';

export default function Index({ categories }) {
    const rows = Array.isArray(categories) ? categories : (categories?.data || []);
    const { data, setData, post, processing, reset, errors } = useForm({
        name: '',
        type: 'destination',
        description: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/admin/categories', { onSuccess: () => reset() });
    };

    const handleDelete = (cat) => {
        if (confirm(`Delete category "${cat.name}"?`)) {
            router.delete(`/admin/categories/${cat.id}`);
        }
    };

    return (
        <Layout title="Categories">
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <form onSubmit={handleSubmit} className="bg-white rounded-xl border border-stone-200 p-6 space-y-4 h-fit">
                    <h3 className="font-semibold text-stone-900">Add Category</h3>
                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">Name *</label>
                        <input
                            type="text"
                            value={data.name}
                            onChange={(e) => setData('name', e.target.value)}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                            required
                        />
                        {errors.name && <p className="text-rose-600 text-xs mt-1">{errors.name}</p>}
                    </div>
                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">Type</label>
                        <select
                            value={data.type}
                            onChange={(e) => setData('type', e.target.value)}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                        >
                            <option value="destination">Destination</option>
                            <option value="culture">Culture & Arts</option>
                            <option value="journal">Journal</option>
                        </select>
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
                        <span>Create Category</span>
                    </button>
                </form>

                <div className="lg:col-span-2 bg-white rounded-xl border border-stone-200 overflow-hidden">
                    <table className="w-full text-left text-sm">
                        <thead className="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
                            <tr>
                                <th className="px-4 py-3">Name</th>
                                <th className="px-4 py-3">Type</th>
                                <th className="px-4 py-3">Slug</th>
                                <th className="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-stone-100">
                            {rows.map((cat) => (
                                <tr key={cat.id}>
                                    <td className="px-4 py-3 font-medium text-stone-900">{cat.name}</td>
                                    <td className="px-4 py-3 capitalize text-stone-600">{cat.type}</td>
                                    <td className="px-4 py-3 text-stone-500">{cat.slug}</td>
                                    <td className="px-4 py-3 text-right">
                                        <button
                                            type="button"
                                            onClick={() => handleDelete(cat)}
                                            className="p-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50"
                                        >
                                            <Trash2 className="w-4 h-4" />
                                        </button>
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
