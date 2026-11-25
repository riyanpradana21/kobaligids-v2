import { useState } from 'react';
import { Link, useForm } from '@inertiajs/react';
import Layout from '../Shared/Layout';
import { ArrowLeft, Save } from 'lucide-react';

const LOCALES = ['nl', 'id', 'fr'];

export default function Form({ article = null, categories = [], tags = [] }) {
    const isEdit = Boolean(article);
    const [activeLocale, setActiveLocale] = useState('nl');

    const initialTranslations = {};
    LOCALES.forEach((code) => {
        const found = article?.translations?.find((t) => t.locale === code);
        initialTranslations[code] = {
            title: found?.title || '',
            excerpt: found?.excerpt || '',
            content: found?.content || '',
        };
    });

    const { data, setData, post, put, processing, errors } = useForm({
        title: article?.title || '',
        slug: article?.slug || '',
        category_id: article?.category_id || '',
        featured_image: article?.featured_image || '',
        excerpt: article?.excerpt || '',
        content: article?.content || '',
        reading_time: article?.reading_time ?? 5,
        status: article?.status || 'draft',
        is_featured: article?.is_featured ?? false,
        tag_ids: article?.tags?.map((t) => t.id) || [],
        translations: initialTranslations,
        seo: {
            meta_title: article?.seo?.meta_title || '',
            meta_description: article?.seo?.meta_description || '',
        },
    });

    const toggleTag = (id) => {
        const exists = data.tag_ids.includes(id);
        setData('tag_ids', exists ? data.tag_ids.filter((t) => t !== id) : [...data.tag_ids, id]);
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) {
            put(`/admin/articles/${article.id}`);
        } else {
            post('/admin/articles');
        }
    };

    return (
        <Layout title={isEdit ? `Edit: ${article.title}` : 'Write New Article'}>
            <div className="mb-6">
                <Link href="/admin/articles" className="inline-flex items-center gap-1.5 text-sm text-stone-600 hover:text-stone-900">
                    <ArrowLeft className="w-4 h-4" />
                    <span>Back to Journal</span>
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
                        <label className="block text-sm font-medium text-stone-700 mb-1">Excerpt</label>
                        <textarea
                            rows="2"
                            value={data.excerpt}
                            onChange={(e) => setData('excerpt', e.target.value)}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                        />
                    </div>

                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">Content</label>
                        <textarea
                            rows="8"
                            value={data.content}
                            onChange={(e) => setData('content', e.target.value)}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                        />
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label className="block text-sm font-medium text-stone-700 mb-1">Reading Time (min)</label>
                            <input
                                type="number"
                                value={data.reading_time}
                                onChange={(e) => setData('reading_time', e.target.value)}
                                className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                            />
                        </div>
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
                                <span>Featured Story</span>
                            </label>
                        </div>
                    </div>

                    {tags.length > 0 && (
                        <div>
                            <label className="block text-sm font-medium text-stone-700 mb-2">Tags</label>
                            <div className="flex flex-wrap gap-2">
                                {tags.map((tag) => (
                                    <button
                                        key={tag.id}
                                        type="button"
                                        onClick={() => toggleTag(tag.id)}
                                        className={`px-3 py-1 rounded-full text-xs font-medium border ${
                                            data.tag_ids.includes(tag.id)
                                                ? 'bg-amber-600 text-white border-amber-600'
                                                : 'bg-white text-stone-700 border-stone-300'
                                        }`}
                                    >
                                        {tag.name}
                                    </button>
                                ))}
                            </div>
                        </div>
                    )}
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
                        placeholder={`Excerpt (${activeLocale.toUpperCase()})`}
                        value={data.translations[activeLocale]?.excerpt || ''}
                        onChange={(e) =>
                            setData('translations', {
                                ...data.translations,
                                [activeLocale]: { ...data.translations[activeLocale], excerpt: e.target.value },
                            })
                        }
                        className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                    />
                    <textarea
                        rows="5"
                        placeholder={`Content (${activeLocale.toUpperCase()})`}
                        value={data.translations[activeLocale]?.content || ''}
                        onChange={(e) =>
                            setData('translations', {
                                ...data.translations,
                                [activeLocale]: { ...data.translations[activeLocale], content: e.target.value },
                            })
                        }
                        className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                    />
                </div>

                <div className="flex justify-end gap-3">
                    <Link href="/admin/articles" className="px-4 py-2 rounded-lg border border-stone-300 text-sm font-medium text-stone-700">
                        Cancel
                    </Link>
                    <button
                        type="submit"
                        disabled={processing}
                        className="inline-flex items-center gap-2 px-5 py-2 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium"
                    >
                        <Save className="w-4 h-4" />
                        <span>{processing ? 'Saving...' : 'Save Article'}</span>
                    </button>
                </div>
            </form>
        </Layout>
    );
}
