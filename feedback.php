<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .feedback {
          background-color: #f5f5f5;
          padding: 60px 20px;
          text-align: center;
        }
      
        .feedback h3 {
          font-size: 2rem;
          margin-bottom: 1rem;
          color: #2f3e46;
        }
      
        .feedback p {
          font-size: 1.1rem;
          margin-bottom: 20px;
          color: #555;
        }
      
        .feedback form {
          max-width: 600px;
          margin: 0 auto;
          text-align: left;
        }
      
        .feedback label {
          font-size: 1rem;
          color: #333;
          display: block;
          margin-bottom: 5px;
        }
      
        .feedback input,
        .feedback select,
        .feedback textarea {
          width: 100%;
          padding: 10px;
          margin-bottom: 15px;
          border: 1px solid #ccc;
          border-radius: 5px;
          font-size: 1rem;
        }
      
        .feedback button {
          padding: 0.8rem 2rem;
          font-size: 1rem;
          background-color: #84a98c;
          color: white;
          border: none;
          border-radius: 5px;
          cursor: pointer;
          transition: background 0.3s ease;
        }
      
        .feedback button:hover {
          background-color: #52796f;
        }
      </style>
</head>
<body>
    <section class="feedback" id="feedback">
        <div class="container">
          <h3>Student Feedback Form</h3>
          <p>We value your feedback! Please take a moment to share your thoughts about the course.</p>
          <form action="https://example.com/submit-feedback" method="post" style="margin-top: 20px;">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" placeholder="Enter your name" required><br><br>
      
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required><br><br>
      
            <label for="rating">Course Rating:</label>
            <select id="rating" name="rating" required>
              <option value="">Select</option>
              <option value="5">Excellent</option>
              <option value="4">Very Good</option>
              <option value="3">Good</option>
              <option value="2">Fair</option>
              <option value="1">Poor</option>
            </select><br><br>
      
            <label for="comments">Comments:</label>
            <textarea id="comments" name="comments" rows="5" placeholder="Write your feedback here..." required></textarea><br><br>
      
            <button type="submit" class="cta-button">Submit Feedback</button>
          </form>
        </div>
      </section>
</body>
</html>