import { useState } from 'react';
import { Link, router, useForm } from '@inertiajs/react';
import Layout from '../Shared/Layout';
import { ArrowLeft, Save, RefreshCw, Star } from 'lucide-react';
import { useT } from '../../hooks/useT';

const LOCALES = [
    { code: 'nl', label: 'Nederlands (NL)' },
    { code: 'id', label: 'Indonesia (ID)' },
    { code: 'fr', label: 'Français (FR)' },
];

export default function Form({ item = null, categories = [] }) {
    const { t } = useT();
    const isEdit = Boolean(item);
    const [activeLocale, setActiveLocale] = useState('nl');

    const initialTranslations = {};
    LOCALES.forEach(({ code }) => {
        const found = item?.translations?.find((tr) => tr.locale === code);
        initialTranslations[code] = {
            title: found?.title || '',
            introduction: found?.introduction || '',
            full_content: found?.full_content || '',
            historical_background: found?.historical_background || '',
            cultural_meaning: found?.cultural_meaning || '',
            traditional_practice: found?.traditional_practice || '',
        };
    });

    const { data, setData, post, put, processing, errors } = useForm({
        title: item?.title || '',
        slug: item?.slug || '',
        category_id: item?.category_id || '',
        cultural_region: item?.cultural_region || '',
        featured_image: item?.featured_image || '',
        introduction: item?.introduction || '',
        full_content: item?.full_content || '',
        historical_background: item?.historical_background || '',
        cultural_meaning: item?.cultural_meaning || '',
        traditional_practice: item?.traditional_practice || '',
        references_sources: item?.references_sources || '',
        rating: item?.rating ?? 4.85,
        review_count: item?.review_count ?? 120,
        rating_source: item?.rating_source || 'Google Maps',
        google_place_id: item?.google_place_id || '',
        google_maps_url: item?.google_maps_url || '',
        is_recommended: item?.is_recommended ?? false,
        is_featured: item?.is_featured ?? false,
        status: item?.status || 'published',
        sort_order: item?.sort_order ?? 0,
        location_details: {
            venue: item?.location_details?.venue || '',
            regency: item?.location_details?.regency || '',
            district: item?.location_details?.district || '',
            address: item?.location_details?.address || '',
            distance_denpasar: item?.location_details?.distance_denpasar || '',
            distance_ubud: item?.location_details?.distance_ubud || '',
            nearest_landmark: item?.location_details?.nearest_landmark || '',
            access_notes: item?.location_details?.access_notes || '',
        },
        event_details: {
            schedule_season: item?.event_details?.schedule_season || '',
            opening_hours: item?.event_details?.opening_hours || '',
            entrance_fee: item?.event_details?.entrance_fee || '',
            recommended_duration: item?.event_details?.recommended_duration || '',
            dress_code: item?.event_details?.dress_code || '',
        },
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

    const handleSyncRating = () => {
        if (isEdit) {
            router.post(`/admin/culture-arts/${item.id}/sync-rating`, {}, { preserveScroll: true });
        }
    };

    const inputClass = 'w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#8B5E3C] focus:bg-white transition-colors';

    return (
        <Layout title={isEdit ? `${t('admin.common.edit', 'Edit')}: ${item.title}` : t('admin.dashboard.new_culture', 'Add Culture & Art')}>
            <div className="mb-6 flex items-center justify-between">
                <Link href="/admin/culture-arts" className="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-slate-500 hover:text-[#8B5E3C]">
                    <ArrowLeft className="w-4 h-4" />
                    <span>{t('admin.common.back', 'Back')}</span>
                </Link>
                {isEdit && (
                    <button
                        type="button"
                        onClick={handleSyncRating}
                        className="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-[#8B5E3C]/30 bg-[#8B5E3C]/10 text-[#8B5E3C] text-xs font-bold hover:bg-[#8B5E3C] hover:text-white transition-colors cursor-pointer"
                    >
                        <RefreshCw className="w-3.5 h-3.5" />
                        <span>{t('admin.common.sync_rating', 'Sync Google Rating')}</span>
                    </button>
                )}
            </div>

            <form onSubmit={handleSubmit} className="space-y-6">
                {/* 1. Primary Info */}
                <div className="bg-white rounded-2xl border border-slate-100 shadow-xs p-6 space-y-5">
                    <h3 className="text-sm font-bold uppercase tracking-wider text-slate-900 border-b border-slate-100 pb-3">
                        {t('admin.form.primary_info', 'Primary Information (English Default)')}
                    </h3>

                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Title *</label>
                            <input type="text" value={data.title} onChange={(e) => setData('title', e.target.value)} className={inputClass} required />
                            {errors.title && <p className="text-rose-600 text-xs mt-1">{errors.title}</p>}
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Slug</label>
                            <input type="text" value={data.slug} onChange={(e) => setData('slug', e.target.value)} className={inputClass} />
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Category</label>
                            <select value={data.category_id} onChange={(e) => setData('category_id', e.target.value)} className={inputClass}>
                                <option value="">Select Category</option>
                                {categories.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
                            </select>
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Cultural Region</label>
                            <input type="text" value={data.cultural_region} onChange={(e) => setData('cultural_region', e.target.value)} className={inputClass} />
                        </div>
                    </div>

                    <div>
                        <label className="block text-xs font-bold text-slate-600 mb-1.5">Featured Image URL</label>
                        <input type="text" value={data.featured_image} onChange={(e) => setData('featured_image', e.target.value)} className={inputClass} />
                    </div>

                    <div>
                        <label className="block text-xs font-bold text-slate-600 mb-1.5">Short Introduction</label>
                        <textarea rows="2" value={data.introduction} onChange={(e) => setData('introduction', e.target.value)} className={inputClass} />
                    </div>

                    <div>
                        <label className="block text-xs font-bold text-slate-600 mb-1.5">Full Informative Guide</label>
                        <textarea rows="6" value={data.full_content} onChange={(e) => setData('full_content', e.target.value)} className={inputClass} />
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Historical Background</label>
                            <textarea rows="3" value={data.historical_background} onChange={(e) => setData('historical_background', e.target.value)} className={inputClass} />
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Cultural Meaning</label>
                            <textarea rows="3" value={data.cultural_meaning} onChange={(e) => setData('cultural_meaning', e.target.value)} className={inputClass} />
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Traditional Practice</label>
                            <textarea rows="3" value={data.traditional_practice} onChange={(e) => setData('traditional_practice', e.target.value)} className={inputClass} />
                        </div>
                    </div>
                </div>

                {/* 2. Rating & Recommendation */}
                <div className="bg-white rounded-2xl border border-slate-100 shadow-xs p-6 space-y-5">
                    <h3 className="text-sm font-bold uppercase tracking-wider text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                        <Star className="w-4 h-4 text-amber-400 fill-amber-400" />
                        <span>{t('admin.form.rating_section', 'Traveler Rating & Recommendation')}</span>
                    </h3>

                    <div className="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">{t('admin.common.rating', 'Rating')} (1.0 - 5.0)</label>
                            <input type="number" step="0.05" min="1" max="5" value={data.rating} onChange={(e) => setData('rating', e.target.value)} className={inputClass} />
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">{t('admin.common.reviews', 'Reviews')}</label>
                            <input type="number" min="0" value={data.review_count} onChange={(e) => setData('review_count', e.target.value)} className={inputClass} />
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Rating Source</label>
                            <select value={data.rating_source} onChange={(e) => setData('rating_source', e.target.value)} className={inputClass}>
                                <option value="Google Maps">Google Maps</option>
                                <option value="TripAdvisor">TripAdvisor</option>
                                <option value="Klook / Travel App">Klook / Travel App</option>
                            </select>
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Google Place ID (Optional)</label>
                            <input type="text" value={data.google_place_id} onChange={(e) => setData('google_place_id', e.target.value)} className={inputClass} />
                        </div>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">{t('admin.common.status', 'Status')}</label>
                            <select value={data.status} onChange={(e) => setData('status', e.target.value)} className={inputClass}>
                                <option value="published">{t('admin.common.published', 'Published')}</option>
                                <option value="draft">{t('admin.common.draft', 'Draft')}</option>
                                <option value="archived">{t('admin.common.archived', 'Archived')}</option>
                            </select>
                        </div>
                        <label className="flex items-center gap-2.5 text-sm font-semibold text-slate-700 pt-6 cursor-pointer">
                            <input type="checkbox" checked={data.is_recommended} onChange={(e) => setData('is_recommended', e.target.checked)} className="rounded text-[#8B5E3C]" />
                            <span>&#9733; {t('admin.common.recommended', 'Recommended')} (Landing Carousel)</span>
                        </label>
                        <label className="flex items-center gap-2.5 text-sm font-semibold text-slate-700 pt-6 cursor-pointer">
                            <input type="checkbox" checked={data.is_featured} onChange={(e) => setData('is_featured', e.target.checked)} className="rounded text-[#8B5E3C]" />
                            <span>{t('admin.common.featured', 'Featured')}</span>
                        </label>
                    </div>
                </div>

                {/* 3. Detailed Location & Venue Access */}
                <div className="bg-white rounded-2xl border border-slate-100 shadow-xs p-6 space-y-5">
                    <h3 className="text-sm font-bold uppercase tracking-wider text-slate-900 border-b border-slate-100 pb-3">
                        {t('admin.form.location_section', 'Detailed Location & Access (No Google Maps Dependency)')}
                    </h3>

                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Venue / Temple / Village</label>
                            <input type="text" value={data.location_details.venue} onChange={(e) => setData('location_details', { ...data.location_details, venue: e.target.value })} className={inputClass} />
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Regency</label>
                            <input type="text" value={data.location_details.regency} onChange={(e) => setData('location_details', { ...data.location_details, regency: e.target.value })} className={inputClass} />
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">District</label>
                            <input type="text" value={data.location_details.district} onChange={(e) => setData('location_details', { ...data.location_details, district: e.target.value })} className={inputClass} />
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Distance from Denpasar</label>
                            <input type="text" value={data.location_details.distance_denpasar} onChange={(e) => setData('location_details', { ...data.location_details, distance_denpasar: e.target.value })} className={inputClass} />
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Distance from Ubud</label>
                            <input type="text" value={data.location_details.distance_ubud} onChange={(e) => setData('location_details', { ...data.location_details, distance_ubud: e.target.value })} className={inputClass} />
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Nearest Landmark</label>
                            <input type="text" value={data.location_details.nearest_landmark} onChange={(e) => setData('location_details', { ...data.location_details, nearest_landmark: e.target.value })} className={inputClass} />
                        </div>
                    </div>

                    <div>
                        <label className="block text-xs font-bold text-slate-600 mb-1.5">Full Address</label>
                        <input type="text" value={data.location_details.address} onChange={(e) => setData('location_details', { ...data.location_details, address: e.target.value })} className={inputClass} />
                    </div>
                    <div>
                        <label className="block text-xs font-bold text-slate-600 mb-1.5">Access Notes</label>
                        <textarea rows="2" value={data.location_details.access_notes} onChange={(e) => setData('location_details', { ...data.location_details, access_notes: e.target.value })} className={inputClass} />
                    </div>
                </div>

                {/* 4. Practical Event & Schedule Details */}
                <div className="bg-white rounded-2xl border border-slate-100 shadow-xs p-6 space-y-5">
                    <h3 className="text-sm font-bold uppercase tracking-wider text-slate-900 border-b border-slate-100 pb-3">
                        {t('admin.form.visitor_section', 'Practical Visitor & Event Details')}
                    </h3>
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Schedule / Annual Season</label>
                            <input type="text" value={data.event_details.schedule_season} onChange={(e) => setData('event_details', { ...data.event_details, schedule_season: e.target.value })} className={inputClass} />
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Opening Hours</label>
                            <input type="text" value={data.event_details.opening_hours} onChange={(e) => setData('event_details', { ...data.event_details, opening_hours: e.target.value })} className={inputClass} />
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Entrance Fee / Ticket</label>
                            <input type="text" value={data.event_details.entrance_fee} onChange={(e) => setData('event_details', { ...data.event_details, entrance_fee: e.target.value })} className={inputClass} />
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Recommended Duration</label>
                            <input type="text" value={data.event_details.recommended_duration} onChange={(e) => setData('event_details', { ...data.event_details, recommended_duration: e.target.value })} className={inputClass} />
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Dress Code / Etiquette</label>
                            <input type="text" value={data.event_details.dress_code} onChange={(e) => setData('event_details', { ...data.event_details, dress_code: e.target.value })} className={inputClass} />
                        </div>
                    </div>
                </div>

                {/* 5. Translations */}
                <div className="bg-white rounded-2xl border border-slate-100 shadow-xs p-6 space-y-5">
                    <div className="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-3">
                        <h3 className="text-sm font-bold uppercase tracking-wider text-slate-900">
                            {t('admin.form.translations', 'Multilingual Translations (NL / ID / FR)')}
                        </h3>
                        <div className="flex gap-1.5">
                            {LOCALES.map((loc) => (
                                <button
                                    key={loc.code}
                                    type="button"
                                    onClick={() => setActiveLocale(loc.code)}
                                    className={`px-3.5 py-1.5 rounded-full text-xs font-bold cursor-pointer transition-colors ${
                                        activeLocale === loc.code ? 'bg-[#8B5E3C] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
                                    }`}
                                >
                                    {loc.label}
                                </button>
                            ))}
                        </div>
                    </div>

                    <div className="space-y-4">
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Localized Title ({activeLocale.toUpperCase()})</label>
                            <input
                                type="text"
                                value={data.translations[activeLocale].title}
                                onChange={(e) => setData('translations', {
                                    ...data.translations,
                                    [activeLocale]: { ...data.translations[activeLocale], title: e.target.value },
                                })}
                                className={inputClass}
                            />
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Localized Introduction ({activeLocale.toUpperCase()})</label>
                            <textarea
                                rows="2"
                                value={data.translations[activeLocale].introduction}
                                onChange={(e) => setData('translations', {
                                    ...data.translations,
                                    [activeLocale]: { ...data.translations[activeLocale], introduction: e.target.value },
                                })}
                                className={inputClass}
                            />
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-slate-600 mb-1.5">Localized Full Content ({activeLocale.toUpperCase()})</label>
                            <textarea
                                rows="5"
                                value={data.translations[activeLocale].full_content}
                                onChange={(e) => setData('translations', {
                                    ...data.translations,
                                    [activeLocale]: { ...data.translations[activeLocale], full_content: e.target.value },
                                })}
                                className={inputClass}
                            />
                        </div>
                    </div>
                </div>

                <div className="flex justify-end gap-3">
                    <Link href="/admin/culture-arts" className="px-6 py-2.5 rounded-full border border-slate-200 text-xs font-bold uppercase tracking-wider text-slate-600 hover:bg-slate-100">
                        {t('admin.common.cancel', 'Cancel')}
                    </Link>
                    <button
                        type="submit"
                        disabled={processing}
                        className="inline-flex items-center gap-2 px-7 py-2.5 rounded-full bg-[#8B5E3C] hover:bg-[#704A2F] text-white text-xs font-bold uppercase tracking-wider shadow-lg shadow-[#8B5E3C]/20 cursor-pointer disabled:opacity-50"
                    >
                        <Save className="w-4 h-4" />
                        <span>{processing ? t('admin.common.saving', 'Saving...') : t('admin.common.save', 'Save Changes')}</span>
                    </button>
                </div>
            </form>
        </Layout>
    );
}
