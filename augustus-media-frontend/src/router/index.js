import { createRouter, createWebHistory } from "vue-router";
import Login from "../pages/Login.vue";
import NewsList from "../pages/NewsList.vue";
import NewsDetail from "../pages/NewsDetail.vue";
import TrendingNews from "../pages/TrendingNews.vue";
import Search from "../pages/Search.vue";
import AdminDashboard from "../pages/AdminDashboard.vue";
import ManageUsers from "../pages/ManageUsers.vue";
import ManagePosts from "../pages/ManagePosts.vue";
import { useAuthStore } from "../store/auth";

const routes = [
  { path: "/", name: "home", component: NewsList },
  { path: "/trending", name: "trending", component: TrendingNews },
  { path: "/search", name: "search", component: Search },
  { path: "/post/:id", name: "news-detail", component: NewsDetail },
  { path: "/login", name: "login", component: Login },
  {
    path: "/admin",
    name: "admin",
    component: AdminDashboard,
    meta: { requiresAuth: true, requiresRole: ["admin"] },
  },
  {
    path: "/admin/posts",
    name: "posts",
    component: ManagePosts,
    meta: { requiresAuth: true, requiresRole: ["admin"] },
  },
  {
    path: "/admin/users",
    name: "users",
    component: ManageUsers,
    meta: { requiresAuth: true, requiresRole: ["admin"] },
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach((to, _, next) => {
  const auth = useAuthStore();

  if (to.meta.requiresAuth && !auth.isLoggedIn) {
    return next({ name: "login" });
  }

  if (to.meta.requiresRole && auth.user) {
    const userRole = auth.user.role;
    const requiredRoles = to.meta.requiresRole;
    
    if (!requiredRoles.includes(userRole)) {
      return next({ name: "home" });
    }
  }

  next();
});

export default router;
