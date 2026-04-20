<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Chat Room</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #e9eef5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .chat-container {
            width: 900px;
            height: 650px;
            background: #fff;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        /* HEADER UPDATED */
        .chat-header {
            background: #4f46e5;
            color: white;
            padding: 15px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 18px;
            font-weight: bold;
        }

        .logout-btn {
            background: #ef4444;
            border: none;
            color: white;
            padding: 8px 14px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 13px;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: #b91c1c;
        }

        .chat-box {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background: #f9fafb;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .message {
            max-width: 60%;
            padding: 12px 14px;
            border-radius: 14px;
            font-size: 14px;
            line-height: 1.4;
        }

        .left {
            background: #e5e7eb;
            align-self: flex-start;
        }

        .right {
            background: #4f46e5;
            color: white;
            align-self: flex-end;
        }

        .chat-input {
            display: flex;
            padding: 12px;
            border-top: 1px solid #ddd;
            background: #fff;
        }

        .chat-input input {
            flex: 1;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 25px;
            outline: none;
            font-size: 14px;
        }

        .chat-input button {
            margin-left: 10px;
            padding: 12px 18px;
            border: none;
            background: #4f46e5;
            color: white;
            border-radius: 25px;
            cursor: pointer;
        }

        .chat-input button:hover {
            background: #3730a3;
        }
        .left strong{
            font-size: larger;
            font-weight: bolder;
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="chat-container">

        <div class="chat-header">
            <span>Chat Room</span>

            <!-- LOGOUT BUTTON -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-btn" type="submit">Logout</button>
            </form>
        </div>

        <div class="chat-box">
            @foreach($chats as $chat)
            <div class="message  {{ $chat->sender_id == auth()->id() ? 'right' : 'left' }}"><strong>{{ $chat->users->name }} : </strong>{{ $chat->message }}</div>
            @endforeach
        </div>

        <div class="chat-input">
            <input type="text" required id="message" placeholder="Type a message...">
            <button onclick="sendMessage()">Send</button>
        </div>

    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        function sendMessage() {
            let message = $('#message').val();

            if (message.trim() === '') return;

            $.ajax({
                url: "{{ route('chat.send') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    message: message
                },
                success: function(res) {
                    if (res.success) {
                        $('#message').val('');
                    }
                }
            });
        }
    </script>
    <script type="module">
        window.Echo.channel('user-register')
            .listen('UserEvent', (e) => {

                // determine side (left/right)
                let side = (e.name === "{{ auth()->user()->name }}") ? 'right' : 'left';

                // append message to chat box
                $('.chat-box').append(`
                <div class="message ${side}">
                    <strong>${side === 'right' ? 'You' : e.name} :</strong>
                    ${e.message}
                </div>
            `);

                // auto scroll to bottom
                $('.chat-box').scrollTop($('.chat-box')[0].scrollHeight);
            });
    </script>
</body>

</html>