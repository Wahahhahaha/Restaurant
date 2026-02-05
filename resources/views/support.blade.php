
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
      padding: 80px 0 40px;
    }

    .support-container {
      max-width: 1100px;
      margin: 0 auto;
      padding: 0 20px;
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

    .ticket-column,
    .chat-column {
      background-color: white;
      border-radius: 24px;
      box-shadow: 0 10px 35px rgba(122, 94, 75, 0.1);
      overflow: hidden;
      position: relative;
    }

    .ticket-column::before,
    .chat-column::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--warm-beige), #d9bfa5);
    }

    .ticket-column {
      width: 32%;
      display: flex;
      flex-direction: column;
    }
    .section-title {
      font-family: 'Playfair Display', serif;
      font-size: 20px;
      font-weight: 700;
      margin: 24px 32px 20px;
      color: var(--brown);
    }

    .ticket-form {
      display: flex;
      gap: 12px;
      padding: 0 32px 24px;
      border-bottom: 1px solid #f5f0ec;
    }

    .input-subject {
      flex: 1;
      padding: 12px 16px;
      border-radius: 14px;
      border: 1px solid #e9d7c7;
      font-size: 15px;
      font-family: 'Inter', sans-serif;
      background: var(--sand);
      color: var(--brown);
    }

    .input-subject:focus {
      outline: none;
      border-color: var(--warm-beige);
      box-shadow: 0 0 0 3px rgba(217, 191, 165, 0.2);
    }

    .btn-primary {
      background-color: var(--warm-beige);
      border: none;
      color: var(--brown);
      padding: 12px 24px;
      border-radius: 14px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.25s ease;
      box-shadow: 0 4px 10px rgba(232, 213, 196, 0.3);
    }

    .btn-primary:hover {
      background-color: #d9bfa5;
      transform: translateY(-2px);
      box-shadow: 0 6px 14px rgba(232, 213, 196, 0.4);
    }

    .ticket-list {
      list-style: none;
      padding: 0 32px 32px;
      margin: 0;
      overflow-y: auto;
      flex: 1;
    }

    .ticket-list li {
      border-radius: 16px;
      margin-bottom: 16px;
      overflow: hidden;
    }

    .ticket-list li a {
      display: block;
      text-decoration: none;
      color: inherit;
      padding: 16px;
      transition: all 0.2s ease;
    }

    .ticket-list li.active {
      background-color: var(--sand);
    }

    .ticket-list li:not(.active):hover {
      background-color: #f0e8e0;
    }

    .ticket-subject {
      font-size: 16px;
      font-weight: 600;
      margin-bottom: 6px;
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
      padding: 16px 32px;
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
    min-height: 500px;
    max-height: 600px; /* opsional: batas maks tinggi */
  }

  .chat-header {
    padding: 24px 32px 20px;
    border-bottom: 1px solid #f5f0ec;
    flex-shrink: 0; /* agar header tidak menyusut */
  }

    .chat-body {
    flex: 1;
    display: flex;
    flex-direction: column;
    overflow: hidden; /* penting: batasi area dalam */
  }

    .chat-title {
      font-size: 18px;
      font-weight: 600;
      color: var(--brown);
    }
.chat-messages {
    flex: 1;
    padding: 0 32px 24px;
    overflow-y: auto; /* ini yang utama */
    display: flex;
    flex-direction: column;
    scrollbar-width: thin; /* untuk Firefox */
    scrollbar-color: var(--warm-beige) transparent; /* opsional */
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
      margin-left: auto;
      text-align: right;
    }

    .chat-message.from-cs {
      margin-right: auto;
      text-align: left;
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

    .from-user .chat-bubble {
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
    flex-shrink: 0; /* agar form tidak menyusut */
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

    .chat-form button {
      margin-top: 16px;
      float: right;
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
      .ticket-column {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="support-container">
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
      <div class="ticket-column">
        <h2 class="section-title">My Tickets</h2>

        <form action="/support/ticket" method="post" class="ticket-form">
          @csrf
          <input type="text" name="subject" class="input-subject" placeholder="Write ticket subject" required>
          <button type="submit" class="btn-primary">Send</button>
        </form>

        <ul class="ticket-list">
          <?php foreach ($tickets as $ticket): ?>
            <li class="<?= $activeTicket && $activeTicket->ticketid === $ticket->ticketid ? 'active' : '' ?>">
              <a href="/support?ticketid=<?= $ticket->ticketid ?>">
                <div class="ticket-subject">
                  <?= htmlspecialchars($ticket->subject) ?>
                </div>
                <div class="ticket-meta">
                  <span class="badge-status status-<?= $ticket->status == 'open' ? 'waiting' : ($ticket->status == 'answered' ? 'active' : 'closed') ?>">
                    <?= ucfirst($ticket->status == 'open' ? 'Waiting' : ($ticket->status == 'answered' ? 'Answered' : 'Resolved')) ?>
                  </span>
                  <span class="ticket-date">
                    Last Update: <?= date('d M Y H:i', strtotime($ticket->updated_at ?? $ticket->created_at)) ?>
                  </span>
                </div>
              </a>
            </li>
          <?php endforeach; ?>

          <?php if ($tickets->isEmpty()): ?>
            <li class="ticket-empty">
              No tickets yet
            </li>
          <?php endif; ?>
        </ul>
      </div>

<div class="chat-column">
  <?php if (!$activeTicket): ?>
    <!-- ... tampilan pilih ticket ... -->
  <?php else: ?>
    <div class="chat-header">
      <div class="chat-title">
        <?= htmlspecialchars($activeTicket->subject) ?>
      </div>
      <div>
        <span class="badge-status status-<?= htmlspecialchars($activeTicket->status) ?>">
          <?= ucfirst(htmlspecialchars($activeTicket->status)) ?>
        </span>
      </div>
    </div>

    <!-- WRAPPER BARU -->
    <div class="chat-body">
      <div class="chat-messages">
        <?php foreach ($messages as $msg): ?>
          <div class="chat-message <?= $msg->sender_role === 'user' ? 'from-user' : 'from-cs' ?>">
            <div class="chat-meta">
              <?= $msg->sender_role === 'user' ? 'You' : 'Support' ?>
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
    </div> <!-- tutup .chat-body -->

    <?php if (in_array($activeTicket->status, ['waiting', 'active'])): ?>
      <form action="/support/messages/<?= $activeTicket->ticketid ?>" method="post" class="chat-form">
        @csrf
        <textarea name="message" required placeholder="Type your message to support"></textarea>
        <button type="submit" class="btn-primary">Send Message</button>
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
</body>
</html>