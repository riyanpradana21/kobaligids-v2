import { router, useForm } from '@inertiajs/react';
import Layout from '../Shared/Layout';
import { Upload, Trash2, Copy } from 'lucide-react';

export default function Index({ media }) {
    const items = media?.data || [];
    const { data, setData, post, processing, reset, errors } = useForm({
        file: null,
        name: '',
        alt_text: '',
    });

    const handleUpload = (e) => {
        e.preventDefault();
        post('/admin/media', {
            forceFormData: true,
            onSuccess: () => reset(),
        });
    };

    const copyPath = (path) => {
        navigator.clipboard?.writeText(path);
    };

    const handleDelete = (item) => {
        if (confirm(`Delete media "${item.name}"?`)) {
            router.delete(`/admin/media/${item.id}`);
        }
    };

    return (
        <Layout title="Media Library">
            <form onSubmit={handleUpload} className="bg-white rounded-xl border border-stone-200 p-6 mb-6">
                <h3 className="font-semibold text-stone-900 mb-4">Upload New Media</h3>
                <div className="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                    <div>
                        <label className="block text-xs font-medium text-stone-600 mb-1">Image File *</label>
                        <input
                            type="file"
                            accept="image/*"
                            onChange={(e) => setData('file', e.target.files[0])}
                            className="w-full text-sm text-stone-600"
                            required
                        />
                        {errors.file && <p className="text-rose-600 text-xs mt-1">{errors.file}</p>}
                    </div>
                    <div>
                        <label className="block text-xs font-medium text-stone-600 mb-1">Title</label>
                        <input
                            type="text"
                            value={data.name}
                            onChange={(e) => setData('name', e.target.value)}
                            placeholder="Optional display name"
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                        />
                    </div>
                    <div>
                        <label className="block text-xs font-medium text-stone-600 mb-1">Alt Text</label>
                        <input
                            type="text"
                            value={data.alt_text}
                            onChange={(e) => setData('alt_text', e.target.value)}
                            placeholder="SEO alt description"
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                        />
                    </div>
                    <button
                        type="submit"
                        disabled={processing}
                        className="inline-flex items-center justify-center gap-2 bg-amber-600 hover:bg-amber-700 text-white py-2 px-4 rounded-lg text-sm font-medium"
                    >
                        <Upload className="w-4 h-4" />
                        <span>{processing ? 'Uploading...' : 'Upload'}</span>
                    </button>
                </div>
            </form>

            <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                {items.map((item) => (
                    <div key={item.id} className="bg-white rounded-xl border border-stone-200 overflow-hidden flex flex-col">
                        <div className="aspect-square bg-stone-100 overflow-hidden">
                            <img src={item.file_path} alt={item.alt_text || item.name} className="w-full h-full object-cover" />
                        </div>
                        <div className="p-3 flex-1 flex flex-col justify-between gap-2">
                            <div className="text-xs font-medium text-stone-800 truncate">{item.name}</div>
                            <div className="flex items-center justify-between gap-1">
                                <button
                                    type="button"
                                    onClick={() => copyPath(item.file_path)}
                                    className="inline-flex items-center gap-1 text-xs text-stone-600 hover:text-stone-900"
                                    title="Copy URL"
                                >
                                    <Copy className="w-3.5 h-3.5" />
                                    <span>Copy URL</span>
                                </button>
                                <button
                                    type="button"
                                    onClick={() => handleDelete(item)}
                                    className="text-rose-500 hover:text-rose-700"
                                >
                                    <Trash2 className="w-3.5 h-3.5" />
                                </button>
                            </div>
                        </div>
                    </div>
                ))}
            </div>
        </Layout>
    );
}
