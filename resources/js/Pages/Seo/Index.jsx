import { router, useForm } from '@inertiajs/react';
import Layout from '../Shared/Layout';
import { Plus, Trash2, SearchCheck } from 'lucide-react';

export default function Index({ redirects = [], metadataCount = 0 }) {
    const { data, setData, post, processing, reset, errors } = useForm({
        source_url: '',
        target_url: '',
        status_code: '301',
        is_active: true,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/admin/seo/redirects', { onSuccess: () => reset('source_url', 'target_url') });
    };

    const handleDelete = (item) => {
        if (confirm(`Delete redirect from ${item.source_url}?`)) {
            router.delete(`/admin/seo/redirects/${item.id}`);
        }
    };

    return (
        <Layout title="SEO & Redirects">
            <div className="mb-6 bg-white rounded-xl border border-stone-200 p-5 flex items-center justify-between">
                <div className="flex items-center gap-3">
                    <div className="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                        <SearchCheck className="w-5 h-5" />
                    </div>
                    <div>
                        <div className="text-sm font-semibold text-stone-900">SEO Metadata Entries</div>
                        <div className="text-xs text-stone-500">{metadataCount} active SEO metadata records across content</div>
                    </div>
                </div>
                <div className="flex gap-3 text-xs">
                    <a href="/sitemap.xml" target="_blank" rel="noreferrer" className="text-amber-700 hover:underline">
                        View sitemap.xml
                    </a>
                    <a href="/robots.txt" target="_blank" rel="noreferrer" className="text-amber-700 hover:underline">
                        View robots.txt
                    </a>
                </div>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <form onSubmit={handleSubmit} className="bg-white rounded-xl border border-stone-200 p-6 space-y-4 h-fit">
                    <h3 className="font-semibold text-stone-900">Add URL Redirect</h3>
                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">Source Path *</label>
                        <input
                            type="text"
                            placeholder="/old-path"
                            value={data.source_url}
                            onChange={(e) => setData('source_url', e.target.value)}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                            required
                        />
                        {errors.source_url && <p className="text-rose-600 text-xs mt-1">{errors.source_url}</p>}
                    </div>
                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">Target URL *</label>
                        <input
                            type="text"
                            placeholder="/destinations/ubud"
                            value={data.target_url}
                            onChange={(e) => setData('target_url', e.target.value)}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                            required
                        />
                    </div>
                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">HTTP Status</label>
                        <select
                            value={data.status_code}
                            onChange={(e) => setData('status_code', e.target.value)}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                        >
                            <option value="301">301 Permanent</option>
                            <option value="302">302 Temporary</option>
                        </select>
                    </div>
                    <button
                        type="submit"
                        disabled={processing}
                        className="w-full inline-flex items-center justify-center gap-2 bg-amber-600 hover:bg-amber-700 text-white py-2 rounded-lg text-sm font-medium"
                    >
                        <Plus className="w-4 h-4" />
                        <span>Add Redirect</span>
                    </button>
                </form>

                <div className="lg:col-span-2 bg-white rounded-xl border border-stone-200 overflow-hidden">
                    <table className="w-full text-left text-sm">
                        <thead className="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
                            <tr>
                                <th className="px-4 py-3">Source</th>
                                <th className="px-4 py-3">Target</th>
                                <th className="px-4 py-3">Code</th>
                                <th className="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-stone-100">
                            {redirects.length === 0 ? (
                                <tr>
                                    <td colSpan="4" className="px-4 py-8 text-center text-stone-400">
                                        No URL redirects configured.
                                    </td>
                                </tr>
                            ) : (
                                redirects.map((r) => (
                                    <tr key={r.id}>
                                        <td className="px-4 py-3 font-mono text-xs">{r.source_url}</td>
                                        <td className="px-4 py-3 font-mono text-xs text-stone-600">{r.target_url}</td>
                                        <td className="px-4 py-3">{r.status_code}</td>
                                        <td className="px-4 py-3 text-right">
                                            <button
                                                type="button"
                                                onClick={() => handleDelete(r)}
                                                className="text-rose-500 hover:text-rose-700"
                                            >
                                                <Trash2 className="w-4 h-4" />
                                            </button>
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </Layout>
    );
}
