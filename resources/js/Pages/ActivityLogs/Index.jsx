import Layout from '../Shared/Layout';

export default function Index({ logs, revisions = [] }) {
    const logRows = logs?.data || [];

    return (
        <Layout title="Activity Logs & Revisions">
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div className="bg-white rounded-xl border border-stone-200 p-6">
                    <h3 className="font-semibold text-stone-900 mb-4">Admin Audit Logs</h3>
                    <div className="divide-y divide-stone-100">
                        {logRows.length === 0 ? (
                            <p className="text-sm text-stone-400 py-4">No audit events recorded.</p>
                        ) : (
                            logRows.map((log) => (
                                <div key={log.id} className="py-3 text-sm flex items-start justify-between gap-3">
                                    <div>
                                        <span className="font-medium text-stone-900">{log.admin?.name || 'System'}</span>{' '}
                                        <span className="text-stone-600">{log.action}</span>{' '}
                                        <span className="font-medium text-amber-700">{log.model_type}</span>
                                        {log.model_id && <span className="text-stone-400"> #{log.model_id}</span>}
                                    </div>
                                    <span className="text-xs text-stone-400 shrink-0">
                                        {new Date(log.created_at).toLocaleString()}
                                    </span>
                                </div>
                            ))
                        )}
                    </div>
                </div>

                <div className="bg-white rounded-xl border border-stone-200 p-6">
                    <h3 className="font-semibold text-stone-900 mb-4">Content Revision History</h3>
                    <div className="divide-y divide-stone-100">
                        {revisions.length === 0 ? (
                            <p className="text-sm text-stone-400 py-4">No content revisions yet.</p>
                        ) : (
                            revisions.map((rev) => (
                                <div key={rev.id} className="py-3 text-sm flex items-start justify-between gap-3">
                                    <div>
                                        <div className="font-medium text-stone-900">
                                            {rev.revisionable_type?.split('\\').pop()} #{rev.revisionable_id}
                                        </div>
                                        <div className="text-xs text-stone-500">
                                            Updated by {rev.admin?.name || 'Admin'}
                                        </div>
                                    </div>
                                    <span className="text-xs text-stone-400 shrink-0">
                                        {new Date(rev.created_at).toLocaleString()}
                                    </span>
                                </div>
                            ))
                        )}
                    </div>
                </div>
            </div>
        </Layout>
    );
}
