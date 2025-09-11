import type { Course } from "../types/course";
import { useState, useEffect, useRef } from "react";

interface Props {
  course: Course;
  onEdit: (course: Course) => void;
  onDelete: (courseId: number) => void;
}

export default function CourseCard({
  course,
  onEdit,
  onDelete,
}: Props) {
  const [isMenuOpen, setIsMenuOpen] = useState(false);
  const menuRef = useRef<HTMLDivElement>(null);

  useEffect(() => {
    function handleClickOutside(event: MouseEvent) {
      if (
        menuRef.current &&
        !menuRef.current.contains(event.target as Node)
      ) {
        setIsMenuOpen(false);
      }
    }

    document.addEventListener("mousedown", handleClickOutside);
    return () =>
      document.removeEventListener("mousedown", handleClickOutside);
  }, []);

  return (
    <div className="relative bg-white border border-gray-200 rounded-md p-4 shadow-sm hover:shadow transition">
      {/* Dropdown Action (text-based) */}
      <div className="absolute top-3 right-3" ref={menuRef}>
        <div className="relative inline-block text-left">
          <button
            onClick={() => setIsMenuOpen((prev) => !prev)}
            className="text-sm text-gray-500 hover:text-gray-900 focus:outline-none"
          >
            Manage
          </button>

          {isMenuOpen && (
            <div className="absolute right-0 z-10 mt-2 w-28 origin-top-right rounded-md bg-white border border-gray-200 shadow-lg">
              <button
                onClick={() => onEdit(course)}
                className="block w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100"
              >
                Edit
              </button>
              <button
                onClick={() => onDelete(course.id)}
                className="block w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-gray-100"
              >
                Delete
              </button>
            </div>
          )}
        </div>
      </div>

      {/* Course Name */}
      <div className="text-base sm:text-lg font-semibold text-gray-900 tracking-tight pr-16">
        {course.name}
      </div>

      {/* Course Details */}
      <div className="mt-3 text-sm text-gray-700 space-y-1">
        <p>
          <span className="font-medium text-gray-800">Start:</span>{" "}
          {new Date(course.start_datetime).toLocaleString()}
        </p>
        <p>
          <span className="font-medium text-gray-800">End:</span>{" "}
          {new Date(course.end_datetime).toLocaleString()}
        </p>
        <p>
          <span className="font-medium text-gray-800">Status:</span>{" "}
          <span
            className={`font-medium ${
              course.status === "active"
                ? "text-[#A2C530]"
                : "text-gray-500"
            }`}
          >
            {course.status}
          </span>
        </p>
      </div>
    </div>
  );
}
