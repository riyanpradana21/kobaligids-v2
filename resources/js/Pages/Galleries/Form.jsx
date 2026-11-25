import { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import Layout from '../Shared/Layout';
import { ArrowLeft, Save } from 'lucide-react';

export default function Form({ gallery, availableMedia = [] }) {
    const [selectedIds, setSelectedIds] = useState(gallery?.media?.map((m) => m.id) || []);

    const toggle = (id) => {
        setSelectedIds((prev) => (prev.includes(id) ? prev.filter((x) => x !== id) : [...prev, id]));
    };

    const saveMedia = () => {
        router.post(`/admin/galleries/${gallery.id}/sync-media`, { media_ids: selectedIds });
    };

    return (
        <Layout title={`Gallery: ${gallery.title}`}>
            <div className="mb-6 flex items-center justify-between">
                <Link href="/admin/galleries" className="inline-flex items-center gap-1.5 text-sm text-stone-600">
                    <ArrowLeft className="w-4 h-4" />
                    <span>Back to Galleries</span>
                </Link>
                <button
                    type="button"
                    onClick={saveMedia}
                    className="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-stone-900 text-white text-sm font-medium"
                >
                    <Save className="w-4 h-4" />
                    <span>Save Selection ({selectedIds.length})</span>
                </button>
            </div>

            <div className="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-4">
                {availableMedia.map((m) => {
                    const active = selectedIds.includes(m.id);
                    return (
                        <button
                            key={m.id}
                            type="button"
                            onClick={() => toggle(m.id)}
                            className={`rounded-xl overflow-hidden border-2 text-left transition-all ${
                                active ? 'border-amber-600 ring-2 ring-amber-500/30' : 'border-stone-200'
                            }`}
                        >
                            <img src={m.file_path} alt={m.name} className="aspect-square w-full object-cover" />
                            <div className="p-2 text-xs truncate bg-white">{m.name}</div>
                        </button>
                    );
                })}
            </div>
        </Layout>
    );
}
