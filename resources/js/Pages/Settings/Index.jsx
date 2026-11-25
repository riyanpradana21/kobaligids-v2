import { useState } from 'react';
import { router } from '@inertiajs/react';
import Layout from '../Shared/Layout';
import { Save, Globe } from 'lucide-react';

export default function Index({ settings = {}, languages = [] }) {
    const flatInitial = Object.values(settings).flat().map((s) => ({
        key: s.key,
        value: s.value || '',
        group: s.group,
        type: s.type,
    }));

    const [items, setItems] = useState(flatInitial);

    const updateValue = (key, value) => {
        setItems((prev) => prev.map((i) => (i.key === key ? { ...i, value } : i)));
    };

    const handleSave = (e) => {
        e.preventDefault();
        router.put('/admin/settings', { settings: items });
    };

    const handleToggleLang = (id) => {
        router.post(`/admin/languages/${id}/toggle`);
    };

    const groups = Object.keys(settings);

    return (
        <Layout title="Website Configuration">
            <div className="space-y-6">
                {/* Languages */}
                <div className="bg-white rounded-xl border border-stone-200 p-6">
                    <div className="flex items-center gap-2 mb-4">
                        <Globe className="w-4 h-4 text-amber-600" />
                        <h3 className="font-semibold text-stone-900">Active Languages</h3>
                    </div>
                    <div className="flex flex-wrap gap-3">
                        {languages.map((lang) => (
                            <button
                                key={lang.id}
                                type="button"
                                onClick={() => handleToggleLang(lang.id)}
                                disabled={lang.is_default}
                                className={`px-4 py-2 rounded-lg border text-sm font-medium ${
                                    lang.is_active
                                        ? 'bg-emerald-50 border-emerald-200 text-emerald-800'
                                        : 'bg-stone-50 border-stone-200 text-stone-500'
                                }`}
                            >
                                {lang.name} ({lang.code.toUpperCase()}) {lang.is_default ? '· Default' : ''}
                            </button>
                        ))}
                    </div>
                </div>

                {/* Settings Form */}
                <form onSubmit={handleSave} className="space-y-6">
                    {groups.map((group) => (
                        <div key={group} className="bg-white rounded-xl border border-stone-200 p-6 space-y-4">
                            <h3 className="font-semibold text-stone-900 capitalize border-b border-stone-100 pb-2">
                                {group.replace('_', ' ')} Settings
                            </h3>
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                {items
                                    .filter((i) => i.group === group)
                                    .map((item) => (
                                        <div key={item.key}>
                                            <label className="block text-xs font-medium text-stone-600 mb-1 uppercase tracking-wider">
                                                {item.key.replace(/_/g, ' ')}
                                            </label>
                                            <input
                                                type="text"
                                                value={item.value}
                                                onChange={(e) => updateValue(item.key, e.target.value)}
                                                className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                                            />
                                        </div>
                                    ))}
                            </div>
                        </div>
                    ))}

                    <div className="flex justify-end">
                        <button
                            type="submit"
                            className="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium"
                        >
                            <Save className="w-4 h-4" />
                            <span>Save Configuration</span>
                        </button>
                    </div>
                </form>
            </div>
        </Layout>
    );
}
