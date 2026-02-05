<table border="0" cellpadding="0" cellspacing="0" width="100%" class="wrapperBody" style="max-width:600px;    margin: 0px auto;">
	<tbody>
		<tr>
			<td align="center" valign="top">
				<table border="0" cellpadding="0" cellspacing="0" width="100%" class="tableCard" style="background-color:#fff;border-color:#e5e5e5;border-style:solid;border-width:0 1px 1px 1px;">
					<tbody>
						<tr>
							<td style="background-color:#f36f21;font-size:1px;line-height:3px" class="topBorder" height="3">&nbsp;</td>
						</tr>
						
						<tr>
							<td style="padding-bottom: 20px;" align="center" valign="top" class="imgHero">
								<a href="#" style="text-decoration:none" target="_blank">
									<img alt="" border="0" src="https://vietnamcopyright.vn/storage/settings/zKzR44J193wAj5uVBW5CuGquiHgePVsVQ8HzlBr6.png" style="width:100%;max-width:160px;height:auto;display:block;color: #f9f9f9;" width="600">
								</a>
							</td>
						</tr>
						<tr>
							<td style="padding-bottom: 5px; padding-left: 20px; padding-right: 20px;" align="center" valign="top" class="mainTitle">
								<h2 class="text" style="color:#000;font-family:Poppins,Helvetica,Arial,sans-serif;font-size:28px;font-weight:500;font-style:normal;letter-spacing:normal;line-height:36px;text-transform:none;text-align:center;padding:0;margin:0">Xin chào quản trị VIPS</h2>
							</td>
						</tr>
						<tr>
							<td style="padding-bottom: 30px; padding-left: 20px; padding-right: 20px;" align="center" valign="top" class="subTitle">
								<h4 class="text" style="color:#999;font-family:Poppins,Helvetica,Arial,sans-serif;font-size:16px;font-weight:500;font-style:normal;letter-spacing:normal;line-height:24px;text-transform:none;text-align:center;padding:0;margin:0">Thông tin liên hệ từ vietnamcopyright.vn</h4>
							</td>
						</tr>
						<tr>
							<td style="padding-bottom: 30px; padding-left: 20px; padding-right: 20px;" align="left" valign="top" class="subTitle">
    							<p><strong>Họ và tên:</strong> {{ $name }}</p>
                                <p><strong>Email: {{ $email }}</strong> </p>
                                @if (!empty($phone))
                                    <p><strong>Số điện thoại:</strong> {{ $phone }}</p>
                                @endif
                                @if (!empty($title))
                                     <p><strong>Tiêu đề:</strong> {{ $title }}</p>
                                @endif
                               
                                <p><strong>Nội dung liên hệ:</strong></p>
                                <p>{{ $content }}</p>
                                
                                <hr>
                                <p><i>Email này được gửi tự động từ hệ thống website. Vui lòng không phản hồi trực tiếp.</i></p>
                            </td>
						</tr>
						<tr>
							<td style="font-size:1px;line-height:1px" height="20">&nbsp;</td>
						</tr>
						
					</tbody>
				</table>
				<table border="0" cellpadding="0" cellspacing="0" width="100%" class="space">
					<tbody>
						<tr>
							<td style="font-size:1px;line-height:1px" height="30">&nbsp;</td>
						</tr>
					</tbody>
				</table>
			</td>
		</tr>
	</tbody>
</table>