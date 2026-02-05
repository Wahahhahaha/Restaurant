<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Customer Support Panel</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;500;600&display=swap');

    :root {
      --beige: #fdf9f5;
      --warm-beige: #e8d5c4;
      --brown: #7a5e4b;
      --light-brown: #9c8a7d;
      --sand: #f8f4f0;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background-color: var(--beige);
      color: var(--brown);
      line-height: 1.6;
      margin: 0;
      padding: 50px 0 40px;
    }

    .support-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }

    .page-title {
      font-family: 'Playfair Display', serif;
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 24px;
      color: var(--brown);
      letter-spacing: -0.5px;
    }

    .alert-success,
    .alert-error {
      border-radius: 14px;
      padding: 14px 20px;
      margin-bottom: 24px;
      font-size: 15px;
      font-weight: 500;
    }

    .alert-success {
      background-color: #e6f4f1;
      color: #2d7d70;
    }

    .alert-error {
      background-color: #fde2dd;
      color: #a23b2a;
    }

    .support-layout {
      display: flex;
      gap: 24px;
    }

    .list-column {
      width: 35%;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .ticket-group {
      background-color: white;
      border-radius: 24px;
      box-shadow: 0 10px 35px rgba(122, 94, 75, 0.1);
      overflow: hidden;
      position: relative;
    }

    .ticket-group::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--warm-beige), #d9bfa5);
    }

    .group-title {
      font-family: 'Playfair Display', serif;
      font-size: 18px;
      font-weight: 700;
      padding: 20px 32px 16px;
      color: var(--brown);
      border-bottom: 1px solid #f5f0ec;
    }

    .ticket-list {
      list-style: none;
      padding: 0 32px 24px;
      margin: 0;
      max-height: 200px;
      overflow-y: auto;
    }

    .ticket-item {
      border-radius: 16px;
      margin-bottom: 12px;
      overflow: hidden;
    }

    .ticket-item a {
      display: block;
      text-decoration: none;
      color: inherit;
      padding: 14px;
      transition: all 0.2s ease;
    }

    .ticket-item.active {
      background-color: var(--sand);
    }

    .ticket-item:not(.active):hover {
      background-color: #f0e8e0;
    }

    .ticket-subject {
      font-size: 16px;
      font-weight: 600;
      margin-bottom: 4px;
      color: var(--brown);
    }

    .ticket-meta {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 14px;
      color: var(--light-brown);
    }

    .badge-status {
      padding: 4px 12px;
      border-radius: 50px;
      font-size: 12px;
      font-weight: 600;
      text-transform: capitalize;
    }

    .status-waiting { background-color: #fff5d6; color: #8a6d2f; }
    .status-active { background-color: #e6f4f1; color: #2d7d70; }
    .status-expired { background-color: #fde2dd; color: #a23b2a; }
    .status-closed { background-color: #e8e3f5; color: #4f3f88; }

    .ticket-empty {
      padding: 14px 32px;
      font-size: 15px;
      color: var(--light-brown);
      text-align: center;
    }

    .chat-column {
      flex: 1;
      background-color: white;
      border-radius: 24px;
      box-shadow: 0 10px 35px rgba(122, 94, 75, 0.1);
      overflow: hidden;
      position: relative;
      display: flex;
      flex-direction: column;
      min-height: 300px;
      max-height: 500px;
    }

    .chat-header {
      padding: 24px 32px 20px;
      border-bottom: 1px solid #f5f0ec;
      flex-shrink: 0;
    }

    .chat-title {
      font-size: 18px;
      font-weight: 600;
      color: var(--brown);
    }

    .chat-subject {
      font-size: 20px;
      font-weight: 700;
      color: var(--brown);
    }

    .chat-user {
      font-size: 15px;
      color: var(--light-brown);
    }

    .chat-body {
      flex: 1;
      display: flex;
      flex-direction: column;
      overflow: hidden;
    }

    .chat-messages {
      flex: 1;
      padding: 0 32px 24px;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
      scrollbar-width: thin;
      scrollbar-color: var(--warm-beige) transparent;
    }

    .chat-messages::-webkit-scrollbar {
      width: 6px;
    }

    .chat-messages::-webkit-scrollbar-track {
      background: transparent;
    }

    .chat-messages::-webkit-scrollbar-thumb {
      background: var(--warm-beige);
      border-radius: 3px;
    }

    .chat-message {
      margin-bottom: 20px;
      max-width: 75%;
    }

    .chat-message.from-user {
      margin-right: auto;
      text-align: left;
    }

    .chat-message.from-cs {
      margin-left: auto;
      text-align: right;
    }

    .chat-meta {
      font-size: 12px;
      color: var(--light-brown);
      margin-bottom: 6px;
    }

    .chat-bubble {
      display: inline-block;
      padding: 12px 16px;
      border-radius: 18px;
      font-size: 15px;
      line-height: 1.5;
      background-color: var(--sand);
    }

    .from-cs .chat-bubble {
      background-color: var(--warm-beige);
      color: var(--brown);
    }

    .chat-empty {
      font-size: 15px;
      color: var(--light-brown);
      text-align: center;
      padding: 32px 0;
    }

    .chat-form {
      padding: 24px 32px 32px;
      border-top: 1px solid #f5f0ec;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .chat-form textarea {
      width: 100%;
      resize: vertical;
      min-height: 80px;
      max-height: 160px;
      border-radius: 16px;
      border: 1px solid #e9d7c7;
      padding: 14px 18px;
      font-size: 15px;
      font-family: 'Inter', sans-serif;
      background: var(--sand);
      color: var(--brown);
    }

    .chat-form textarea:focus {
      outline: none;
      border-color: var(--warm-beige);
      box-shadow: 0 0 0 3px rgba(217, 191, 165, 0.2);
    }

    .chat-form-actions {
      display: flex;
      gap: 12px;
      width: 100%;
    }

    .chat-form select {
      flex: 1;
      padding: 8px 12px;
      border-radius: 12px;
      border: 1px solid #e9d7c7;
      background: var(--sand);
      color: var(--brown);
      font-size: 14px;
    }

    .chat-form .btn-primary {
      flex: 1;
      background-color: var(--warm-beige);
      border: none;
      color: var(--brown);
      padding: 8px 16px;
      border-radius: 12px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.25s ease;
      box-shadow: 0 3px 8px rgba(232, 213, 196, 0.3);
    }

    .chat-form .btn-primary:hover {
      background-color: #d9bfa5;
      transform: translateY(-1px);
      box-shadow: 0 5px 12px rgba(232, 213, 196, 0.4);
    }

    .chat-closed {
      padding: 24px 32px;
      font-size: 15px;
      color: var(--light-brown);
      line-height: 1.6;
    }

    @media (max-width: 900px) {
      .support-layout {
        flex-direction: column;
      }
      .list-column {
        width: 100%;
      }
      .chat-form-actions {
        flex-direction: column;
      }
      .chat-form select,
      .chat-form .btn-primary {
        width: 100%;
      }
    }
  </style>
</head>
<body>

  <div class="support-container">
    <h1 class="page-title">Customer Support Panel</h1>

    <?php if (session('success')): ?>
      <div class="alert-success">
        <?= htmlspecialchars(session('success')) ?>
      </div>
    <?php endif; ?>

    <?php if (session('error')): ?>
      <div class="alert-error">
        <?= htmlspecialchars(session('error')) ?>
      </div>
    <?php endif; ?>

    <div class="support-layout">
      <div class="list-column">
        <div class="ticket-group">
          <div class="group-title">Waiting Tickets</div>
          <ul class="ticket-list">
            <?php foreach ($waitingTickets as $ticket): ?>
              <?php
                $isActive = $activeTicket && $activeTicket->ticketid === $ticket->ticketid;
                $username = $ticket->user ? $ticket->user->username : 'User #' . $ticket->userid;
              ?>
              <li class="ticket-item <?= $isActive ? 'active' : '' ?>">
                <a href="/support/cs?ticketid=<?= $ticket->ticketid ?>">
                  <div class="ticket-subject">
                    <?= htmlspecialchars($ticket->subject) ?>
                  </div>
                  <div class="ticket-meta">
                    <span><?= htmlspecialchars($username) ?></span>
                    <span class="badge-status status-<?= htmlspecialchars($ticket->status) ?>">
                      <?= ucfirst(htmlspecialchars($ticket->status)) ?>
                    </span>
                  </div>
                </a>
              </li>
            <?php endforeach; ?>

            <?php if ($waitingTickets->isEmpty()): ?>
              <li class="ticket-empty">
                No waiting tickets.
              </li>
            <?php endif; ?>
          </ul>
        </div>

        <div class="ticket-group">
          <div class="group-title">Active Tickets</div>
          <ul class="ticket-list">
            <?php foreach ($activeTickets as $ticket): ?>
              <?php
                $isActive = $activeTicket && $activeTicket->ticketid === $ticket->ticketid;
                $username = $ticket->user ? $ticket->user->username : 'User #' . $ticket->userid;
              ?>
              <li class="ticket-item <?= $isActive ? 'active' : '' ?>">
                <a href="/support/cs?ticketid=<?= $ticket->ticketid ?>">
                  <div class="ticket-subject">
                    <?= htmlspecialchars($ticket->subject) ?>
                  </div>
                  <div class="ticket-meta">
                    <span><?= htmlspecialchars($username) ?></span>
                    <span class="badge-status status-<?= htmlspecialchars($ticket->status) ?>">
                      <?= ucfirst(htmlspecialchars($ticket->status)) ?>
                    </span>
                  </div>
                </a>
              </li>
            <?php endforeach; ?>

            <?php if ($activeTickets->isEmpty()): ?>
              <li class="ticket-empty">
                No active tickets.
              </li>
            <?php endif; ?>
          </ul>
        </div>
      </div>

      <div class="chat-column">
        <?php if (!$activeTicket): ?>
          <div style="padding: 40px 32px; text-align: center; color: var(--light-brown);">
            <i class="bi bi-chat-dots" style="font-size: 48px; opacity: 0.6; margin-bottom: 16px;"></i>
            <p>Select a ticket from the left to start chatting with the customer.</p>
          </div>
        <?php else: ?>
          <?php $username = $activeTicket->user ? $activeTicket->user->username : 'User #' . $activeTicket->userid; ?>
          <div class="chat-header">
            <div class="chat-title">
              <div class="chat-subject">
                <?= htmlspecialchars($activeTicket->subject) ?>
              </div>
              <div class="chat-user">
                Customer: <?= htmlspecialchars($username) ?>
              </div>
            </div>
            <div>
              <span class="badge-status status-<?= htmlspecialchars($activeTicket->status) ?>">
                <?= ucfirst(htmlspecialchars($activeTicket->status)) ?>
              </span>
            </div>
          </div>

          <div class="chat-body">
            <div class="chat-messages">
              <?php foreach ($messages as $msg): ?>
                <div class="chat-message <?= $msg->sender_role === 'cs' ? 'from-cs' : 'from-user' ?>">
                  <div class="chat-meta">
                    <?= $msg->sender_role === 'cs' ? 'Support' : 'Customer' ?>
                    ·
                    <?= htmlspecialchars($msg->created_at) ?>
                  </div>
                  <div class="chat-bubble">
                    <?= nl2br(htmlspecialchars($msg->message)) ?>
                  </div>
                </div>
              <?php endforeach; ?>

              <?php if ($messages->isEmpty()): ?>
                <div class="chat-empty">
                  No conversation yet on this ticket.
                </div>
              <?php endif; ?>
            </div>
          </div>

          <?php if (in_array($activeTicket->status, ['waiting', 'active'])): ?>
            <form action="/support/cs/messages/<?= $activeTicket->ticketid ?>" method="post" class="chat-form">
              @csrf
              <input type="hidden" name="ticket_id" value="<?= $activeTicket->ticketid ?>">
              <textarea name="message" required placeholder="Write your reply here..."></textarea>
              <div class="chat-form-actions">
                <select name="status">
                  <option value="answered">Answered</option>
                  <option value="closed">Resolved</option>
                  <option value="open">Awaiting Response</option>
                </select>
                <button type="submit" class="btn-primary">Send</button>
              </div>
            </form>
          <?php else: ?>
            <div class="chat-closed">
              This ticket is <strong><?= htmlspecialchars($activeTicket->status) ?></strong> and no new messages can be sent.
            </div>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Auto-scroll ke bawah -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const chatMessages = document.querySelector('.chat-messages');
      if (chatMessages) {
        chatMessages.scrollTop = chatMessages.scrollHeight;
        
        const alert = document.querySelector('.alert-success, .alert-error');
        if (alert) {
          setTimeout(() => {
            chatMessages.scrollTop = chatMessages.scrollHeight;
          }, 300);
        }
      }
    });
  </script>

</body>
</html>