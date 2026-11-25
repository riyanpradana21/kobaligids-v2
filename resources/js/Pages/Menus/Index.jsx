import { router, useForm } from '@inertiajs/react';
import Layout from '../Shared/Layout';
import { Plus, Trash2 } from 'lucide-react';

export default function Index({ menus = [] }) {
    const firstMenuId = menus[0]?.id || '';
    const { data, setData, post, processing, reset } = useForm({
        menu_id: firstMenuId,
        label: '',
        url: '',
        sort_order: 0,
    });

    const handleAdd = (e) => {
        e.preventDefault();
        if (!data.menu_id) return;
        post(`/admin/menus/${data.menu_id}/items`, { onSuccess: () => reset('label', 'url') });
    };

    const handleDelete = (item) => {
        if (confirm(`Remove menu item "${item.label}"?`)) {
            router.delete(`/admin/menu-items/${item.id}`);
        }
    };

    return (
        <Layout title="Navigation Menus">
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <form onSubmit={handleAdd} className="bg-white rounded-xl border border-stone-200 p-6 space-y-4 h-fit">
                    <h3 className="font-semibold text-stone-900">Add Menu Link</h3>
                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">Menu</label>
                        <select
                            value={data.menu_id}
                            onChange={(e) => setData('menu_id', e.target.value)}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                        >
                            {menus.map((m) => (
                                <option key={m.id} value={m.id}>{m.name} ({m.location})</option>
                            ))}
                        </select>
                    </div>
                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">Label *</label>
                        <input
                            type="text"
                            value={data.label}
                            onChange={(e) => setData('label', e.target.value)}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                            required
                        />
                    </div>
                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">URL *</label>
                        <input
                            type="text"
                            value={data.url}
                            onChange={(e) => setData('url', e.target.value)}
                            placeholder="/destinations"
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                            required
                        />
                    </div>
                    <button
                        type="submit"
                        disabled={processing}
                        className="w-full inline-flex items-center justify-center gap-2 bg-amber-600 hover:bg-amber-700 text-white py-2 rounded-lg text-sm font-medium"
                    >
                        <Plus className="w-4 h-4" />
                        <span>Add Link</span>
                    </button>
                </form>

                <div className="lg:col-span-2 space-y-6">
                    {menus.map((menu) => (
                        <div key={menu.id} className="bg-white rounded-xl border border-stone-200 p-6">
                            <div className="flex items-center justify-between mb-4">
                                <h3 className="font-semibold text-stone-900">{menu.name}</h3>
                                <span className="text-xs px-2.5 py-0.5 rounded-full bg-stone-100 text-stone-600 uppercase">
                                    {menu.location}
                                </span>
                            </div>
                            <div className="divide-y divide-stone-100">
                                {(menu.items || []).map((item) => (
                                    <div key={item.id} className="py-2.5 flex items-center justify-between text-sm">
                                        <div>
                                            <span className="font-medium text-stone-900">{item.label}</span>
                                            <span className="text-stone-400 ml-2">{item.url}</span>
                                        </div>
                                        <button
                                            type="button"
                                            onClick={() => handleDelete(item)}
                                            className="text-rose-500 hover:text-rose-700"
                                        >
                                            <Trash2 className="w-4 h-4" />
                                        </button>
                                    </div>
                                ))}
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </Layout>
    );
}
