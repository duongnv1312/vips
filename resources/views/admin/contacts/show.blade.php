
<p><strong>Họ và tên:</strong> {{ $contact->name }}</p>
<p><strong>Email:</strong> {{ $contact->email }}</p>
<p><strong>Điện thoại:</strong> {{ $contact->phone }}</p>
<p><strong>Tiêu đề:</strong> {{ $contact->title }}</p>
<p><strong>Nội dung:</strong> {{ $contact->content }}</p>
<p><strong>Trạng thái:</strong> {{ $contact->status == 'pending' ? 'Chưa xử lý' : 'Đã xử lý' }}</p>
<p><strong>Ngày gửi:</strong> {{ $contact->created_at->format('d/m/Y') }}</p>

<form action="{{ route('admin.contacts.update', $contact->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('PUT')
    <input type="hidden" name="status" value="processed">
    <button type="submit" class="btn btn-success">Đánh dấu đã xử lý</button>
</form>

<form action="{{ route('admin.contacts.update', $contact->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('PUT')
    <input type="hidden" name="status" value="pending">
    <button type="submit" class="btn btn-warning">Đánh dấu chưa xử lý</button>
</form>
