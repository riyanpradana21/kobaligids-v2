import { useState } from 'react';
import { router } from '@inertiajs/react';
import Layout from '../Shared/Layout';
import { Save, Power } from 'lucide-react';

export default function Index({ sections = [] }) {
    const [editing, setEditing] = useState(
        Object.fromEntries(sections.map((s) => [s.id, { ...s }]))
    );

    const updateField = (id, field, value) => {
        setEditing((prev) => ({
            ...prev,
            [id]: { ...prev[id], [field]: value },
        }));
    };

    const handleSave = (id) => {
        router.put(`/admin/homepage-sections/${id}`, editing[id]);
    };

    const handleToggle = (id) => {
        router.post(`/admin/homepage-sections/${id}/toggle`);
    };

    return (
        <Layout title="Homepage Sections">
            <div className="space-y-6">
                {sections.map((section) => {
                    const state = editing[section.id] || section;
                    return (
                        <div key={section.id} className="bg-white rounded-xl border border-stone-200 p-6 space-y-4">
                            <div className="flex items-center justify-between border-b border-stone-100 pb-3">
                                <div>
                                    <span className="text-xs font-mono uppercase text-amber-700 bg-amber-50 px-2 py-0.5 rounded">
                                        {section.section_key}
                                    </span>
                                    <h3 className="font-semibold text-stone-900 mt-1">{section.title}</h3>
                                </div>
                                <button
                                    type="button"
                                    onClick={() => handleToggle(section.id)}
                                    className={`inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium ${
                                        section.is_active
                                            ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                                            : 'bg-stone-100 text-stone-600 border border-stone-200'
                                    }`}
                                >
                                    <Power className="w-3.5 h-3.5" />
                                    <span>{section.is_active ? 'Active' : 'Hidden'}</span>
                                </button>
                            </div>

                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-xs font-medium text-stone-600 mb-1">Title</label>
                                    <input
                                        type="text"
                                        value={state.title || ''}
                                        onChange={(e) => updateField(section.id, 'title', e.target.value)}
                                        className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                                    />
                                </div>
                                <div>
                                    <label className="block text-xs font-medium text-stone-600 mb-1">Subtitle</label>
                                    <input
                                        type="text"
                                        value={state.subtitle || ''}
                                        onChange={(e) => updateField(section.id, 'subtitle', e.target.value)}
                                        className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                                    />
                                </div>
                                <div>
                                    <label className="block text-xs font-medium text-stone-600 mb-1">Button Text</label>
                                    <input
                                        type="text"
                                        value={state.button_text || ''}
                                        onChange={(e) => updateField(section.id, 'button_text', e.target.value)}
                                        className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                                    />
                                </div>
                                <div>
                                    <label className="block text-xs font-medium text-stone-600 mb-1">Button URL</label>
                                    <input
                                        type="text"
                                        value={state.button_url || ''}
                                        onChange={(e) => updateField(section.id, 'button_url', e.target.value)}
                                        className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                                    />
                                </div>
                            </div>

                            <div>
                                <label className="block text-xs font-medium text-stone-600 mb-1">Content</label>
                                <textarea
                                    rows="2"
                                    value={state.content || ''}
                                    onChange={(e) => updateField(section.id, 'content', e.target.value)}
                                    className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                                />
                            </div>

                            <div className="flex justify-end">
                                <button
                                    type="button"
                                    onClick={() => handleSave(section.id)}
                                    className="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium"
                                >
                                    <Save className="w-4 h-4" />
                                    <span>Save Section</span>
                                </button>
                            </div>
                        </div>
                    );
                })}
            </div>
        </Layout>
    );
}
