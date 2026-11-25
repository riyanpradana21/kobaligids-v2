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
        <div className="min-h-screen flex items-center justify-center bg-stone-100 px-4 py-12">
            <Head title="Admin Login" />
            <div className="w-full max-w-md bg-white rounded-2xl shadow-sm border border-stone-200 p-8">
                <div className="flex flex-col items-center text-center mb-8">
                    <div className="w-12 h-12 rounded-xl bg-amber-600 text-white flex items-center justify-center mb-3 shadow-sm">
                        <Compass className="w-6 h-6" />
                    </div>
                    <h1 className="text-2xl font-bold text-stone-900">Kobaligids CMS</h1>
                    <p className="text-sm text-stone-500 mt-1">Sign in to manage Bali tourism content</p>
                </div>

                {status && (
                    <div className="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                        {status}
                    </div>
                )}

                <form onSubmit={handleSubmit} className="space-y-5">
                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1.5" htmlFor="email">
                            Email Address
                        </label>
                        <div className="relative">
                            <Mail className="w-4 h-4 text-stone-400 absolute left-3.5 top-3" />
                            <input
                                id="email"
                                type="email"
                                className="w-full pl-10 pr-3.5 py-2.5 rounded-lg border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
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
                        <label className="block text-sm font-medium text-stone-700 mb-1.5" htmlFor="password">
                            Password
                        </label>
                        <div className="relative">
                            <Lock className="w-4 h-4 text-stone-400 absolute left-3.5 top-3" />
                            <input
                                id="password"
                                type="password"
                                className="w-full pl-10 pr-3.5 py-2.5 rounded-lg border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                                value={data.password}
                                onChange={(e) => setData('password', e.target.value)}
                                placeholder="••••••••"
                                required
                            />
                        </div>
                        {errors.password && <p className="text-rose-600 text-xs mt-1.5">{errors.password}</p>}
                    </div>

                    <div className="flex items-center justify-between">
                        <label className="flex items-center gap-2 text-sm text-stone-600 cursor-pointer">
                            <input
                                type="checkbox"
                                className="h-4 w-4 text-amber-600 focus:ring-amber-500 border-stone-300 rounded"
                                checked={data.remember}
                                onChange={(e) => setData('remember', e.target.checked)}
                            />
                            <span>Remember me</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        disabled={processing}
                        className="w-full bg-stone-900 hover:bg-stone-800 text-white font-medium py-2.5 rounded-lg text-sm transition-colors disabled:opacity-50"
                    >
                        {processing ? 'Signing in...' : 'Sign In'}
                    </button>
                </form>
            </div>
        </div>
    );
}
