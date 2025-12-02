// ===== API FUNCTIONS =====

const API_BASE = 'http://localhost/ruang-berfikir/api';

async function apiRequest(endpoint, data = {}) {
  try {
    const response = await fetch(`${API_BASE}/${endpoint}`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      credentials: 'include', // Important for cookies/session
      body: JSON.stringify(data)
    });
    
    return await response.json();
  } catch (error) {
    console.error('API Error:', error);
    return { success: false, message: 'Network error' };
  }
}

// Auth Functions
async function register(email, password, username) {
  return await apiRequest('register.php', { email, password, username });
}

async function login(email, password) {
  return await apiRequest('login.php', { email, password });
}

async function getUserData() {
  return await apiRequest('get_user_data.php');
}

// Course Functions
async function enrollCourse(courseId, courseTitle) {
  return await apiRequest('enroll_course.php', {
    course_id: courseId,
    course_title: courseTitle
  });
}

// Quiz Functions
async function saveQuiz(score, points, streak) {
  return await apiRequest('save_quiz.php', { score, points, streak });
}

// Reward Functions
async function redeemReward(rewardId, cost) {
  return await apiRequest('redeem_reward.php', {
    reward_id: rewardId,
    cost: cost
  });
}
