import { router, useForm } from '@inertiajs/react';
import Layout from '../Shared/Layout';
import { UserPlus, Shield, Power } from 'lucide-react';

export default function Index({ admins = [], roles = [] }) {
    const { data, setData, post, processing, reset, errors } = useForm({
        name: '',
        email: '',
        password: '',
        role: 'editor',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/admin/users', { onSuccess: () => reset() });
    };

    const toggleActive = (admin) => {
        router.post(`/admin/users/${admin.id}/toggle`);
    };

    return (
        <Layout title="Admins & Roles">
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <form onSubmit={handleSubmit} className="bg-white rounded-xl border border-stone-200 p-6 space-y-4 h-fit">
                    <h3 className="font-semibold text-stone-900">Create Administrator</h3>
                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">Full Name *</label>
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
                        <label className="block text-sm font-medium text-stone-700 mb-1">Email *</label>
                        <input
                            type="email"
                            value={data.email}
                            onChange={(e) => setData('email', e.target.value)}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                            required
                        />
                        {errors.email && <p className="text-rose-600 text-xs mt-1">{errors.email}</p>}
                    </div>
                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">Password *</label>
                        <input
                            type="password"
                            value={data.password}
                            onChange={(e) => setData('password', e.target.value)}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                            required
                        />
                        {errors.password && <p className="text-rose-600 text-xs mt-1">{errors.password}</p>}
                    </div>
                    <div>
                        <label className="block text-sm font-medium text-stone-700 mb-1">Role</label>
                        <select
                            value={data.role}
                            onChange={(e) => setData('role', e.target.value)}
                            className="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm"
                        >
                            <option value="editor">Editor</option>
                            <option value="super_admin">Super Admin</option>
                        </select>
                    </div>
                    <button
                        type="submit"
                        disabled={processing}
                        className="w-full inline-flex items-center justify-center gap-2 bg-stone-900 hover:bg-stone-800 text-white py-2 rounded-lg text-sm font-medium"
                    >
                        <UserPlus className="w-4 h-4" />
                        <span>Add Admin</span>
                    </button>
                </form>

                <div className="lg:col-span-2 space-y-6">
                    <div className="bg-white rounded-xl border border-stone-200 overflow-hidden">
                        <table className="w-full text-left text-sm">
                            <thead className="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
                                <tr>
                                    <th className="px-4 py-3">Admin</th>
                                    <th className="px-4 py-3">Role</th>
                                    <th className="px-4 py-3">Status</th>
                                    <th className="px-4 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-stone-100">
                                {admins.map((a) => (
                                    <tr key={a.id}>
                                        <td className="px-4 py-3">
                                            <div className="font-medium text-stone-900">{a.name}</div>
                                            <div className="text-xs text-stone-500">{a.email}</div>
                                        </td>
                                        <td className="px-4 py-3 capitalize text-stone-700">{a.role.replace('_', ' ')}</td>
                                        <td className="px-4 py-3">
                                            <span className={`px-2.5 py-0.5 rounded-full text-xs font-medium ${
                                                a.is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-500'
                                            }`}>
                                                {a.is_active ? 'Active' : 'Inactive'}
                                            </span>
                                        </td>
                                        <td className="px-4 py-3 text-right">
                                            <button
                                                type="button"
                                                onClick={() => toggleActive(a)}
                                                className="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-stone-200 text-xs hover:bg-stone-50"
                                            >
                                                <Power className="w-3.5 h-3.5" />
                                                <span>Toggle</span>
                                            </button>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>

                    <div className="bg-white rounded-xl border border-stone-200 p-6">
                        <div className="flex items-center gap-2 mb-4">
                            <Shield className="w-4 h-4 text-amber-600" />
                            <h3 className="font-semibold text-stone-900">System Roles</h3>
                        </div>
                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            {roles.map((r) => (
                                <div key={r.id} className="rounded-lg border border-stone-200 p-4">
                                    <div className="font-semibold text-stone-900 capitalize">{r.name.replace('_', ' ')}</div>
                                    <div className="text-xs text-stone-500 mt-1">
                                        {r.permissions?.length || 0} permissions assigned
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
            </div>
        </Layout>
    );
}
