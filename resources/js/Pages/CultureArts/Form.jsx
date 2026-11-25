import { useState } from 'react';
import { Link, useForm } from '@inertiajs/react';
import Layout from '../Shared/Layout';
import { ArrowLeft, Save } from 'lucide-react';

const LOCALES = ['nl', 'id', 'fr'];

export default function Form({ item = null, categories = [] }) {
    const isEdit = Boolean(item);
    const [activeLocale, setActiveLocale] = useState('nl');

    const initialTranslations = {};
    LOCALES.forEach((code) => {
        const found = item?.translations?.find((t) => t.locale === code);
        initialTranslations[code] = {
            title: found?.title || '',
            short_description: found?.short_description || '',
            full_description: found?.full_description || '',
        };
    });

    const { data, setData, post, put, processing, errors } = useForm({
        title: item?.title || '',
        slug: item?.slug || '',
        category_id: item?.category_id || '',
        featured_image: item?.featured_image || '',
        short_description: item?.short_description || '',
        full_description: item?.full_description || '',
        origin_region: item?.origin_region || '',
        is_featured: item?.is_featured ?? false,
        status: item?.status || 'draft',
        translations: initialTranslations,
        seo: {
            meta_title: item?.seo?.meta_title || '',
            meta_description: item?.seo?.meta_description || '',
        },
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) {
            put(`/admin/culture-arts/${item.id}`);
        } else {
            post('/admin/culture-arts');
        }
    };

    return (
        <Layout title={isEdit ? `Edit: ${item.title}` : 'Add Culture & Art'}>
            <div className="mb-6">
                <Link href="/admin/culture-arts" className="inline-flex items-center gap-1.5 text-sm text-stone-600 hover:text-stone-900">
                    <ArrowLeft className="w-4 h-4" />
                    <span>Back to Culture & Arts</span>
                </Link>
            </div>

            <form onSubmit={handleSubmit} className="space-y-6">
                <div className="bg-white rounded-xl border border-stone-200 p-6 space-y-4">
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
                            <label className="block text-sm font-medium text-stone-700 mb-1">Category</label>
                            <select
                                value={data.category_id}
                                onChange={(e) => setData('category_id', e.target.value)}
                                className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                            >
                                <option value="">Select Category</option>
                                {categories.map((c) => (
                                    <option key={c.id} value={c.id}>{c.name}</option>
                                ))}
                            </select>
                        </div>
                    </div>

                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">Featured Image URL</label>
                        <input
                            type="text"
                            value={data.featured_image}
                            onChange={(e) => setData('featured_image', e.target.value)}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                        />
                    </div>

                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">Short Description</label>
                        <textarea
                            rows="2"
                            value={data.short_description}
                            onChange={(e) => setData('short_description', e.target.value)}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                        />
                    </div>

                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">Full Narrative</label>
                        <textarea
                            rows="6"
                            value={data.full_description}
                            onChange={(e) => setData('full_description', e.target.value)}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                        />
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label className="block text-sm font-medium text-stone-700 mb-1">Status</label>
                            <select
                                value={data.status}
                                onChange={(e) => setData('status', e.target.value)}
                                className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                            >
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                            </select>
                        </div>
                        <div className="flex items-end pb-2">
                            <label className="flex items-center gap-2 text-sm text-stone-700">
                                <input
                                    type="checkbox"
                                    checked={data.is_featured}
                                    onChange={(e) => setData('is_featured', e.target.checked)}
                                    className="rounded border-stone-300 text-amber-600"
                                />
                                <span>Featured on Homepage</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div className="bg-white rounded-xl border border-stone-200 p-6 space-y-4">
                    <div className="flex items-center justify-between border-b border-stone-100 pb-3">
                        <h3 className="text-base font-semibold text-stone-900">Translations</h3>
                        <div className="flex gap-1.5">
                            {LOCALES.map((code) => (
                                <button
                                    key={code}
                                    type="button"
                                    onClick={() => setActiveLocale(code)}
                                    className={`px-3 py-1 rounded-lg text-xs font-medium uppercase ${
                                        activeLocale === code ? 'bg-amber-600 text-white' : 'bg-stone-100 text-stone-700'
                                    }`}
                                >
                                    {code}
                                </button>
                            ))}
                        </div>
                    </div>
                    <input
                        type="text"
                        placeholder={`Title (${activeLocale.toUpperCase()})`}
                        value={data.translations[activeLocale]?.title || ''}
                        onChange={(e) =>
                            setData('translations', {
                                ...data.translations,
                                [activeLocale]: { ...data.translations[activeLocale], title: e.target.value },
                            })
                        }
                        className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                    />
                    <textarea
                        rows="2"
                        placeholder={`Short description (${activeLocale.toUpperCase()})`}
                        value={data.translations[activeLocale]?.short_description || ''}
                        onChange={(e) =>
                            setData('translations', {
                                ...data.translations,
                                [activeLocale]: { ...data.translations[activeLocale], short_description: e.target.value },
                            })
                        }
                        className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                    />
                    <textarea
                        rows="4"
                        placeholder={`Full narrative (${activeLocale.toUpperCase()})`}
                        value={data.translations[activeLocale]?.full_description || ''}
                        onChange={(e) =>
                            setData('translations', {
                                ...data.translations,
                                [activeLocale]: { ...data.translations[activeLocale], full_description: e.target.value },
                            })
                        }
                        className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                    />
                </div>

                <div className="flex justify-end gap-3">
                    <Link href="/admin/culture-arts" className="px-4 py-2 rounded-lg border border-stone-300 text-sm font-medium text-stone-700">
                        Cancel
                    </Link>
                    <button
                        type="submit"
                        disabled={processing}
                        className="inline-flex items-center gap-2 px-5 py-2 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium"
                    >
                        <Save className="w-4 h-4" />
                        <span>{processing ? 'Saving...' : 'Save Item'}</span>
                    </button>
                </div>
            </form>
        </Layout>
    );
}
