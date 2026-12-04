import { Head, useForm } from '@inertiajs/react';
import { Lock, Mail, Compass } from 'lucide-react';

export default function Login({ status }) {
    const { data, setData, post, processing, errors } = useForm({
        email: '',
        password: '',
        remember: false,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/admin/login');
    };

    return (
        <div className="min-h-screen flex items-center justify-center bg-[#0A0A0A] px-4 py-12 font-sans relative overflow-hidden">
            <Head title="Admin Login — Kobaligids" />
            <div className="absolute inset-0 bg-[radial-gradient(circle_at_top,rgba(139,94,60,0.22),transparent_55%)] pointer-events-none" />

            <div className="relative z-10 w-full max-w-md bg-white rounded-[2rem] shadow-2xl border border-white/10 p-8 md:p-10">
                <div className="flex flex-col items-center text-center mb-8">
                    <div className="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#8B5E3C] to-[#5D3A1A] text-white flex items-center justify-center mb-4 shadow-lg shadow-[#8B5E3C]/25">
                        <Compass className="w-6 h-6" />
                    </div>
                    <h1 className="text-2xl font-extrabold italic tracking-tight text-slate-900">
                        Koba<span className="text-[#8B5E3C]">ligids</span> CMS
                    </h1>
                    <p className="text-xs text-slate-500 mt-1.5">Sign in to manage Bali tourism content &amp; recommendations</p>
                </div>

                {status && (
                    <div className="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                        {status}
                    </div>
                )}

                <form onSubmit={handleSubmit} className="space-y-5">
                    <div>
                        <label className="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5" htmlFor="email">
                            Email Address
                        </label>
                        <div className="relative">
                            <Mail className="w-4 h-4 text-slate-400 absolute left-3.5 top-3" />
                            <input
                                id="email"
                                type="email"
                                className="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:border-[#8B5E3C]"
                                value={data.email}
                                onChange={(e) => setData('email', e.target.value)}
                                placeholder="admin@kobaligids.com"
                                required
                                autoFocus
                            />
                        </div>
                        {errors.email && <p className="text-rose-600 text-xs mt-1.5">{errors.email}</p>}
                    </div>

                    <div>
                        <label className="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5" htmlFor="password">
                            Password
                        </label>
                        <div className="relative">
                            <Lock className="w-4 h-4 text-slate-400 absolute left-3.5 top-3" />
                            <input
                                id="password"
                                type="password"
                                className="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:border-[#8B5E3C]"
                                value={data.password}
                                onChange={(e) => setData('password', e.target.value)}
                                placeholder="••••••••"
                                required
                            />
                        </div>
                        {errors.password && <p className="text-rose-600 text-xs mt-1.5">{errors.password}</p>}
                    </div>

                    <div className="flex items-center justify-between">
                        <label className="flex items-center gap-2 text-xs font-medium text-slate-600 cursor-pointer">
                            <input
                                type="checkbox"
                                className="h-4 w-4 text-[#8B5E3C] border-slate-300 rounded"
                                checked={data.remember}
                                onChange={(e) => setData('remember', e.target.checked)}
                            />
                            <span>Remember me</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        disabled={processing}
                        className="w-full bg-[#8B5E3C] hover:bg-[#704A2F] text-white font-bold uppercase tracking-widest py-3 rounded-full text-xs transition-colors shadow-lg shadow-[#8B5E3C]/20 disabled:opacity-50 cursor-pointer"
                    >
                        {processing ? 'Signing in...' : 'Sign In'}
                    </button>
                </form>
            </div>
        </div>
    );
}
