import { useState, useEffect } from "react";
import {
  fetchCourses,
  createCourse,
  updateCourse,
  deleteCourse,
} from "../services/courseService";
import { logoutUser } from "../services/authService";
import CourseCard from "../components/CourseCard";
import CourseFormModal from "../components/CourseFormModal";
import FilterDropdown from "../components/FilterDropdown";
import type { Course } from "../types/course";
import Header from "../components/Header";
import Footer from "../components/Footer";
import { useNavigate } from "react-router-dom";
import useDebounce from "../hooks/useDebounce"; // <-- import hook

export default function CoursesPage() {
  const [courses, setCourses] = useState<Course[]>([]);
  const [filter, setFilter] = useState("");
  const [search, setSearch] = useState("");
  const debouncedSearch = useDebounce(search, 300); // wait 300ms

  const [isModalOpen, setIsModalOpen] = useState(false);
  const [editingCourse, setEditingCourse] = useState<Course | null>(
    null
  );
  const navigate = useNavigate();

  useEffect(() => {
    const loadCourses = async () => {
      try {
        const data = await fetchCourses();
        setCourses(data);
      } catch (error) {
        console.error("Failed to fetch courses", error);
      }
    };
    loadCourses();
  }, []);

  // Apply both filter and search
  const filteredCourses = courses.filter((c) => {
    const matchesFilter = filter ? c.status === filter : true;
    const matchesSearch = debouncedSearch
      ? c.name.toLowerCase().includes(debouncedSearch.toLowerCase())
      : true;
    return matchesFilter && matchesSearch;
  });

  const handleAdd = () => {
    setEditingCourse(null);
    setIsModalOpen(true);
  };

  const handleEdit = (course: Course) => {
    setEditingCourse(course);
    setIsModalOpen(true);
  };

  const handleDelete = async (id: number) => {
    if (confirm("Delete this course?")) {
      try {
        await deleteCourse(id);
        setCourses((prev) => prev.filter((c) => c.id !== id));
      } catch (error) {
        console.error("Failed to delete course", error);
      }
    }
  };

  const handleSubmit = async (data: Omit<Course, "id"> | Course) => {
    try {
      if ("id" in data && data.id) {
        await updateCourse(data.id, data);
        setCourses((prev) =>
          prev.map((c) => (c.id === data.id ? data : c))
        );
      } else {
        const res = await createCourse(data as Omit<Course, "id">);
        const newCourse: Course = {
          ...(data as Omit<Course, "id">),
          id: res.id,
        };
        setCourses((prev) => [...prev, newCourse]);
      }
    } catch (error) {
      console.error("Failed to submit course", error);
    }
    setIsModalOpen(false);
  };

  const handleLogout = async () => {
    try {
      await logoutUser();
      navigate("/"); // redirect to homepage
    } catch (error) {
      console.error("Failed to logout", error);
    }
  };

  return (
    <div className="min-h-screen flex flex-col bg-[#F6F9FC] text-gray-900">
      <Header />

      <main className="flex-1 px-4 sm:px-6 lg:px-8 py-10">
        <div className="max-w-7xl mx-auto">
          <div className="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
            {/* Left side: Filter + Search */}
            <div className="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
              <FilterDropdown value={filter} onChange={setFilter} />
              <input
                type="text"
                placeholder="Search courses..."
                value={search}
                onChange={(e) => setSearch(e.target.value)}
                className="border border-gray-300 rounded-md px-3 py-2 text-sm w-full sm:w-64 h-10"
              />
            </div>

            {/* Right side: Add + Logout */}
            <div className="flex items-center gap-3">
              <button
                onClick={handleAdd}
                className="bg-[#0375D8] text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700"
              >
                + Add Course
              </button>
              <button
                onClick={handleLogout}
                className="bg-red-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-1 transition"
              >
                Logout
              </button>
            </div>
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            {filteredCourses.map((course) => (
              <CourseCard
                key={course.id}
                course={course}
                onEdit={handleEdit}
                onDelete={handleDelete}
              />
            ))}
          </div>
        </div>
      </main>

      <CourseFormModal
        visible={isModalOpen}
        onClose={() => setIsModalOpen(false)}
        onSubmit={handleSubmit}
        initialData={editingCourse}
      />

      <Footer />
    </div>
  );
}
