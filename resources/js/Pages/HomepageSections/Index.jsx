import { useState } from 'react';
import { router } from '@inertiajs/react';
import Layout from '../Shared/Layout';
import { Save, Power, Film } from 'lucide-react';
import { useT } from '../../hooks/useT';

export default function Index({ sections = [] }) {
    const { t } = useT();
    const [editing, setEditing] = useState(
        Object.fromEntries(sections.map((s) => [s.id, { ...s, settings: s.settings || {} }]))
    );

    const updateField = (id, field, value) => {
        setEditing((prev) => ({
            ...prev,
            [id]: { ...prev[id], [field]: value },
        }));
    };

    const updateSetting = (id, key, value) => {
        setEditing((prev) => ({
            ...prev,
            [id]: {
                ...prev[id],
                settings: { ...(prev[id].settings || {}), [key]: value },
            },
        }));
    };

    const handleSave = (id) => {
        router.put(`/admin/homepage-sections/${id}`, editing[id], { preserveScroll: true });
    };

    const handleToggle = (id) => {
        router.post(`/admin/homepage-sections/${id}/toggle`, {}, { preserveScroll: true });
    };

    const inputClass = 'w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm focus:outline-none focus:border-[#8B5E3C] focus:bg-white transition-colors';

    return (
        <Layout title={t('admin.nav.homepage', 'Homepage Sections')}>
            <div className="space-y-6">
                {sections.map((section) => {
                    const state = editing[section.id] || section;
                    const isVideo = section.section_key === 'culture_video';
                    return (
                        <div key={section.id} className="bg-white rounded-2xl border border-slate-100 shadow-xs p-6 space-y-4">
                            <div className="flex items-center justify-between border-b border-slate-100 pb-3">
                                <div>
                                    <span className="text-[10px] font-mono font-bold uppercase text-[#8B5E3C] bg-[#8B5E3C]/10 px-2.5 py-1 rounded-full inline-flex items-center gap-1.5">
                                        {isVideo && <Film className="w-3 h-3" />}
                                        {section.section_key}
                                    </span>
                                    <h3 className="font-bold text-slate-900 mt-1.5">{section.title}</h3>
                                </div>
                                <button
                                    type="button"
                                    onClick={() => handleToggle(section.id)}
                                    className={`inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold cursor-pointer ${
                                        section.is_active
                                            ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                                            : 'bg-slate-100 text-slate-600 border border-slate-200'
                                    }`}
                                >
                                    <Power className="w-3.5 h-3.5" />
                                    <span>{section.is_active ? 'Active' : 'Hidden'}</span>
                                </button>
                            </div>

                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-xs font-bold text-slate-600 mb-1">Title</label>
                                    <input type="text" value={state.title || ''} onChange={(e) => updateField(section.id, 'title', e.target.value)} className={inputClass} />
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-600 mb-1">Subtitle</label>
                                    <input type="text" value={state.subtitle || ''} onChange={(e) => updateField(section.id, 'subtitle', e.target.value)} className={inputClass} />
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-600 mb-1">{isVideo ? 'Play Button Label' : 'Button Text'}</label>
                                    <input type="text" value={state.button_text || ''} onChange={(e) => updateField(section.id, 'button_text', e.target.value)} className={inputClass} />
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-600 mb-1">{isVideo ? 'Video URL (YouTube / Vimeo / MP4)' : 'Button URL'}</label>
                                    <input type="text" value={state.button_url || ''} onChange={(e) => updateField(section.id, 'button_url', e.target.value)} className={inputClass} />
                                </div>
                                <div className="md:col-span-2">
                                    <label className="block text-xs font-bold text-slate-600 mb-1">{isVideo ? 'Poster Image URL' : 'Section Image URL'}</label>
                                    <input type="text" value={state.image_url || ''} onChange={(e) => updateField(section.id, 'image_url', e.target.value)} className={inputClass} />
                                </div>
                                {isVideo && (
                                    <>
                                        <div>
                                            <label className="block text-xs font-bold text-slate-600 mb-1">Video Title</label>
                                            <input type="text" value={state.settings?.video_title || ''} onChange={(e) => updateSetting(section.id, 'video_title', e.target.value)} className={inputClass} />
                                        </div>
                                        <div>
                                            <label className="block text-xs font-bold text-slate-600 mb-1">Caption</label>
                                            <input type="text" value={state.settings?.caption || ''} onChange={(e) => updateSetting(section.id, 'caption', e.target.value)} className={inputClass} />
                                        </div>
                                    </>
                                )}
                            </div>

                            <div>
                                <label className="block text-xs font-bold text-slate-600 mb-1">Content / Description</label>
                                <textarea rows="2" value={state.content || ''} onChange={(e) => updateField(section.id, 'content', e.target.value)} className={inputClass} />
                            </div>

                            <div className="flex justify-end">
                                <button
                                    type="button"
                                    onClick={() => handleSave(section.id)}
                                    className="inline-flex items-center gap-2 px-5 py-2 rounded-full bg-[#8B5E3C] hover:bg-[#704A2F] text-white text-xs font-bold uppercase tracking-wider cursor-pointer transition-colors"
                                >
                                    <Save className="w-4 h-4" />
                                    <span>{t('admin.common.save', 'Save Section')}</span>
                                </button>
                            </div>
                        </div>
                    );
                })}
            </div>
        </Layout>
    );
}
