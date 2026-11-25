import { router, useForm } from '@inertiajs/react';
import Layout from '../Shared/Layout';
import { Trash2, Plus } from 'lucide-react';

export default function Index({ tags }) {
    const rows = Array.isArray(tags) ? tags : (tags?.data || []);
    const { data, setData, post, processing, reset, errors } = useForm({ name: '' });

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/admin/tags', { onSuccess: () => reset() });
    };

    const handleDelete = (tag) => {
        if (confirm(`Delete tag "${tag.name}"?`)) {
            router.delete(`/admin/tags/${tag.id}`);
        }
    };

    return (
        <Layout title="Tags">
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <form onSubmit={handleSubmit} className="bg-white rounded-xl border border-stone-200 p-6 space-y-4 h-fit">
                    <h3 className="font-semibold text-stone-900">Add Tag</h3>
                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">Tag Name *</label>
                        <input
                            type="text"
                            value={data.name}
                            onChange={(e) => setData('name', e.target.value)}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                            required
                        />
                        {errors.name && <p className="text-rose-600 text-xs mt-1">{errors.name}</p>}
                    </div>
                    <button
                        type="submit"
                        disabled={processing}
                        className="w-full inline-flex items-center justify-center gap-2 bg-amber-600 hover:bg-amber-700 text-white py-2 rounded-lg text-sm font-medium"
                    >
                        <Plus className="w-4 h-4" />
                        <span>Create Tag</span>
                    </button>
                </form>

                <div className="lg:col-span-2 bg-white rounded-xl border border-stone-200 p-6">
                    <div className="flex flex-wrap gap-2">
                        {rows.map((tag) => (
                            <span
                                key={tag.id}
                                className="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-stone-100 text-stone-800 text-sm"
                            >
                                <span>{tag.name}</span>
                                <button
                                    type="button"
                                    onClick={() => handleDelete(tag)}
                                    className="text-stone-400 hover:text-rose-600"
                                >
                                    <Trash2 className="w-3.5 h-3.5" />
                                </button>
                            </span>
                        ))}
                    </div>
                </div>
            </div>
        </Layout>
    );
}
