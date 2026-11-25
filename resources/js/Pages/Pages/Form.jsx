import { Link, useForm } from '@inertiajs/react';
import Layout from '../Shared/Layout';
import { ArrowLeft, Save } from 'lucide-react';

export default function Form({ page = null }) {
    const isEdit = Boolean(page);

    const { data, setData, post, put, processing, errors } = useForm({
        title: page?.title || '',
        slug: page?.slug || '',
        content: page?.content || '',
        is_active: page?.is_active ?? true,
        seo: {
            meta_title: page?.seo?.meta_title || '',
            meta_description: page?.seo?.meta_description || '',
        },
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) {
            put(`/admin/pages/${page.id}`);
        } else {
            post('/admin/pages');
        }
    };

    return (
        <Layout title={isEdit ? `Edit Page: ${page.title}` : 'Create Page'}>
            <div className="mb-6">
                <Link href="/admin/pages" className="inline-flex items-center gap-1.5 text-sm text-stone-600 hover:text-stone-900">
                    <ArrowLeft className="w-4 h-4" />
                    <span>Back to Pages</span>
                </Link>
            </div>

            <form onSubmit={handleSubmit} className="bg-white rounded-xl border border-stone-200 p-6 space-y-4">
                <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">Title *</label>
                        <input
                            type="text"
                            value={data.title}
                            onChange={(e) => setData('title', e.target.value)}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                            required
                        />
                        {errors.title && <p className="text-rose-600 text-xs mt-1">{errors.title}</p>}
                    </div>
                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">Slug</label>
                        <input
                            type="text"
                            value={data.slug}
                            onChange={(e) => setData('slug', e.target.value)}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                        />
                    </div>
                </div>

                <div>
                    <label className="block text-sm font-medium text-stone-700 mb-1">Content</label>
                    <textarea
                        rows="10"
                        value={data.content}
                        onChange={(e) => setData('content', e.target.value)}
                        className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                    />
                </div>

                <div className="flex items-center gap-2">
                    <input
                        id="page_is_active"
                        type="checkbox"
                        checked={data.is_active}
                        onChange={(e) => setData('is_active', e.target.checked)}
                        className="rounded border-stone-300 text-amber-600"
                    />
                    <label htmlFor="page_is_active" className="text-sm font-medium text-stone-700">Published / Active</label>
                </div>

                <div className="flex justify-end gap-3 pt-4">
                    <Link href="/admin/pages" className="px-4 py-2 rounded-lg border border-stone-300 text-sm font-medium text-stone-700">
                        Cancel
                    </Link>
                    <button
                        type="submit"
                        disabled={processing}
                        className="inline-flex items-center gap-2 px-5 py-2 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium"
                    >
                        <Save className="w-4 h-4" />
                        <span>{processing ? 'Saving...' : 'Save Page'}</span>
                    </button>
                </div>
            </form>
        </Layout>
    );
}
