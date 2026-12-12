@extends('admin.layout')

@section('title', 'Users management')
@section('description', 'Review and manage customer and administrator accounts.')

@section('page_actions')
    <button class="admin-button" type="button" disabled><i class="bi bi-person-plus" aria-hidden="true"></i> Add user</button>
@endsection

@section('content')
    <div class="admin-stat-row">
        <article class="admin-stat-card"><span class="admin-stat-icon metric-green"><i class="bi bi-people" aria-hidden="true"></i></span><span><small>Customer accounts</small><strong>Not connected</strong></span></article>
        <article class="admin-stat-card"><span class="admin-stat-icon metric-spice"><i class="bi bi-shield-lock" aria-hidden="true"></i></span><span><small>Admin access</small><strong>Not configured</strong></span></article>
    </div>

    <div class="admin-data-notice">
        <i class="bi bi-info-circle" aria-hidden="true"></i>
        <span><strong>Temporary example:</strong> This demo user is not a real account and is not stored in the database.</span>
    </div>

    <section class="admin-panel admin-table-panel">
        <div class="admin-panel-heading">
            <div><h2>All users</h2><p>Live accounts will appear here when user authentication is connected.</p></div>
            <span class="admin-status status-neutral">Preview</span>
        </div>
        <div class="admin-table-scroll">
            <table class="admin-table">
                <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Account status</th></tr></thead>
                <tbody>
                    <tr>
                        <td><strong>Temporary Demo User</strong></td>
                        <td>demo.user@example.test</td>
                        <td>Customer</td>
                        <td><span class="admin-status status-neutral">Temporary demo</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection
