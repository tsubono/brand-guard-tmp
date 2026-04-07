<x-applications.chat
    :application="$application"
    :messages="$messages"
    chat-send-route="mypage.applications.chat-send"
    current-user-type="users"
    :current-user-id="auth()->id()"
/>

