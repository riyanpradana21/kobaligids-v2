import { useState } from 'react';
import { Link, useForm } from '@inertiajs/react';
import Layout from '../Shared/Layout';
import { ArrowLeft, Save } from 'lucide-react';

const LOCALES = [
    { code: 'nl', label: 'Dutch (NL)' },
    { code: 'id', label: 'Indonesian (ID)' },
    { code: 'fr', label: 'French (FR)' },
];

export default function Form({ destination = null, categories = [], regions = [] }) {
    const isEdit = Boolean(destination);
    const [activeLocale, setActiveLocale] = useState('nl');

    const initialTranslations = {};
    LOCALES.forEach(({ code }) => {
        const found = destination?.translations?.find((t) => t.locale === code);
        initialTranslations[code] = {
            name: found?.name || '',
            short_description: found?.short_description || '',
            full_description: found?.full_description || '',
        };
    });

    const { data, setData, post, put, processing, errors } = useForm({
        name: destination?.name || '',
        slug: destination?.slug || '',
        category_id: destination?.category_id || '',
        region: destination?.region || '',
        featured_image: destination?.featured_image || '',
        short_description: destination?.short_description || '',
        full_description: destination?.full_description || '',
        latitude: destination?.latitude ?? '',
        longitude: destination?.longitude ?? '',
        address: destination?.address || '',
        cultural_significance: destination?.cultural_significance || '',
        is_featured: destination?.is_featured ?? false,
        status: destination?.status || 'draft',
        sort_order: destination?.sort_order ?? 0,
        translations: initialTranslations,
        seo: {
            meta_title: destination?.seo?.meta_title || '',
            meta_description: destination?.seo?.meta_description || '',
            meta_keywords: destination?.seo?.meta_keywords || '',
        },
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) {
            put(`/admin/destinations/${destination.id}`);
        } else {
            post('/admin/destinations');
        }
    };

    return (
        <Layout title={isEdit ? `Edit: ${destination.name}` : 'Create Destination'}>
            <div className="mb-6 flex items-center justify-between">
                <Link href="/admin/destinations" className="inline-flex items-center gap-1.5 text-sm text-stone-600 hover:text-stone-900">
                    <ArrowLeft className="w-4 h-4" />
                    <span>Back to Destinations</span>
                </Link>
            </div>

            <form onSubmit={handleSubmit} className="space-y-6">
                <div className="bg-white rounded-xl border border-stone-200 p-6 space-y-5">
                    <h3 className="text-base font-semibold text-stone-900 border-b border-stone-100 pb-3">
                        Primary Information (English Default)
                    </h3>

                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label className="block text-sm font-medium text-stone-700 mb-1">Name *</label>
                            <input
                                type="text"
                                value={data.name}
                                onChange={(e) => setData('name', e.target.value)}
                                className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                                required
                            />
                            {errors.name && <p className="text-rose-600 text-xs mt-1">{errors.name}</p>}
                        </div>
                        <div>
                            <label className="block text-sm font-medium text-stone-700 mb-1">Slug</label>
                            <input
                                type="text"
                                value={data.slug}
                                onChange={(e) => setData('slug', e.target.value)}
                                placeholder="auto-generated-from-name"
                                className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                            />
                            {errors.slug && <p className="text-rose-600 text-xs mt-1">{errors.slug}</p>}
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
                        <div>
                            <label className="block text-sm font-medium text-stone-700 mb-1">Region</label>
                            <input
                                type="text"
                                list="bali-regions"
                                value={data.region}
                                onChange={(e) => setData('region', e.target.value)}
                                placeholder="e.g. Ubud, Karangasem, Tabanan"
                                className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                            />
                            <datalist id="bali-regions">
                                {regions.map((r) => <option key={r} value={r} />)}
                            </datalist>
                        </div>
                    </div>

                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">Featured Image URL</label>
                        <input
                            type="text"
                            value={data.featured_image}
                            onChange={(e) => setData('featured_image', e.target.value)}
                            placeholder="/storage/... or https://..."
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
                        <label className="block text-sm font-medium text-stone-700 mb-1">Full Description</label>
                        <textarea
                            rows="6"
                            value={data.full_description}
                            onChange={(e) => setData('full_description', e.target.value)}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                        />
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label className="block text-sm font-medium text-stone-700 mb-1">Latitude</label>
                            <input
                                type="number"
                                step="any"
                                value={data.latitude}
                                onChange={(e) => setData('latitude', e.target.value)}
                                placeholder="-8.5069"
                                className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label className="block text-sm font-medium text-stone-700 mb-1">Longitude</label>
                            <input
                                type="number"
                                step="any"
                                value={data.longitude}
                                onChange={(e) => setData('longitude', e.target.value)}
                                placeholder="115.2625"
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
                    </div>

                    <div className="flex items-center gap-6">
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

                {/* Multilingual Translations */}
                <div className="bg-white rounded-xl border border-stone-200 p-6">
                    <div className="flex items-center justify-between border-b border-stone-100 pb-3 mb-4">
                        <h3 className="text-base font-semibold text-stone-900">Translations</h3>
                        <div className="flex gap-1.5">
                            {LOCALES.map(({ code, label }) => (
                                <button
                                    key={code}
                                    type="button"
                                    onClick={() => setActiveLocale(code)}
                                    className={`px-3 py-1.5 rounded-lg text-xs font-medium ${
                                        activeLocale === code
                                            ? 'bg-amber-600 text-white'
                                            : 'bg-stone-100 text-stone-700 hover:bg-stone-200'
                                    }`}
                                >
                                    {label}
                                </button>
                            ))}
                        </div>
                    </div>

                    <div className="space-y-4">
                        <div>
                            <label className="block text-sm font-medium text-stone-700 mb-1">
                                Localized Name ({activeLocale.toUpperCase()})
                            </label>
                            <input
                                type="text"
                                value={data.translations[activeLocale]?.name || ''}
                                onChange={(e) =>
                                    setData('translations', {
                                        ...data.translations,
                                        [activeLocale]: { ...data.translations[activeLocale], name: e.target.value },
                                    })
                                }
                                className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label className="block text-sm font-medium text-stone-700 mb-1">
                                Localized Short Description ({activeLocale.toUpperCase()})
                            </label>
                            <textarea
                                rows="2"
                                value={data.translations[activeLocale]?.short_description || ''}
                                onChange={(e) =>
                                    setData('translations', {
                                        ...data.translations,
                                        [activeLocale]: {
                                            ...data.translations[activeLocale],
                                            short_description: e.target.value,
                                        },
                                    })
                                }
                                className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label className="block text-sm font-medium text-stone-700 mb-1">
                                Localized Full Description ({activeLocale.toUpperCase()})
                            </label>
                            <textarea
                                rows="4"
                                value={data.translations[activeLocale]?.full_description || ''}
                                onChange={(e) =>
                                    setData('translations', {
                                        ...data.translations,
                                        [activeLocale]: {
                                            ...data.translations[activeLocale],
                                            full_description: e.target.value,
                                        },
                                    })
                                }
                                className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                            />
                        </div>
                    </div>
                </div>

                {/* SEO Metadata */}
                <div className="bg-white rounded-xl border border-stone-200 p-6 space-y-4">
                    <h3 className="text-base font-semibold text-stone-900 border-b border-stone-100 pb-3">SEO Metadata</h3>
                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">Meta Title</label>
                        <input
                            type="text"
                            value={data.seo.meta_title}
                            onChange={(e) => setData('seo', { ...data.seo, meta_title: e.target.value })}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                        />
                    </div>
                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">Meta Description</label>
                        <textarea
                            rows="2"
                            value={data.seo.meta_description}
                            onChange={(e) => setData('seo', { ...data.seo, meta_description: e.target.value })}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                        />
                    </div>
                </div>

                <div className="flex justify-end gap-3">
                    <Link
                        href="/admin/destinations"
                        className="px-4 py-2 rounded-lg border border-stone-300 text-sm font-medium text-stone-700 hover:bg-stone-50"
                    >
                        Cancel
                    </Link>
                    <button
                        type="submit"
                        disabled={processing}
                        className="inline-flex items-center gap-2 px-5 py-2 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium disabled:opacity-50"
                    >
                        <Save className="w-4 h-4" />
                        <span>{processing ? 'Saving...' : isEdit ? 'Update Destination' : 'Save Destination'}</span>
                    </button>
                </div>
            </form>
        </Layout>
    );
}
