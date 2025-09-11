import type { Course } from "../types/course";
import { useState, useEffect } from "react";

interface Props {
  visible: boolean;
  onClose: () => void;
  onSubmit: (course: Omit<Course, "id"> | Course) => void;
  initialData?: Course | null;
}

export default function CourseFormModal({
  visible,
  onClose,
  onSubmit,
  initialData,
}: Props) {
  const [formData, setFormData] = useState<
    Omit<Course, "id"> | Course
  >({
    id: 0,
    name: "",
    status: "active",
    start_datetime: "",
    end_datetime: "",
  });

  useEffect(() => {
    if (initialData) {
      setFormData(initialData);
    } else {
      setFormData({
        id: 0,
        name: "",
        status: "active",
        start_datetime: "",
        end_datetime: "",
      });
    }
  }, [initialData]);

  if (!visible) return null;

  return (
    <div className="fixed inset-0 bg-black/20 backdrop-blur-sm flex justify-center items-center z-50">
      <div className="bg-white w-full max-w-md rounded-md shadow-lg p-6 relative">
        <h2 className="text-xl font-semibold mb-4">
          {initialData ? "Edit Course" : "Add Course"}
        </h2>

        <form
          onSubmit={(e) => {
            e.preventDefault();
            const payload =
              "id" in formData && formData.id === 0
                ? {
                    name: formData.name,
                    status: formData.status,
                    start_datetime: formData.start_datetime,
                    end_datetime: formData.end_datetime,
                  }
                : formData;
            onSubmit(payload);
          }}
          className="space-y-4"
        >
          {/* Course Name */}
          <div>
            <label className="block text-sm font-medium text-gray-700">
              Course Name
            </label>
            <input
              type="text"
              className="mt-1 w-full border border-gray-300 rounded-md px-3 py-2 text-sm"
              value={formData.name}
              onChange={(e) =>
                setFormData({ ...formData, name: e.target.value })
              }
              required
            />
          </div>

          {/* Date/Time */}
          <div className="flex flex-col sm:flex-row gap-4">
            <div className="flex-1">
              <label className="block text-sm font-medium text-gray-700">
                Start Date/Time
              </label>
              <input
                type="datetime-local"
                className="mt-1 w-full border border-gray-300 rounded-md px-3 py-2 text-sm"
                value={formData.start_datetime}
                onChange={(e) =>
                  setFormData({
                    ...formData,
                    start_datetime: e.target.value,
                  })
                }
                required
              />
            </div>
            <div className="flex-1">
              <label className="block text-sm font-medium text-gray-700">
                End Date/Time
              </label>
              <input
                type="datetime-local"
                className="mt-1 w-full border border-gray-300 rounded-md px-3 py-2 text-sm"
                value={formData.end_datetime}
                onChange={(e) =>
                  setFormData({
                    ...formData,
                    end_datetime: e.target.value,
                  })
                }
                required
              />
            </div>
          </div>

          {/* Status */}
          <div>
            <label className="block text-sm font-medium text-gray-700">
              Status
            </label>
            <select
              className="mt-1 w-full border border-gray-300 rounded-md px-3 py-2 text-sm"
              value={formData.status}
              onChange={(e) =>
                setFormData({
                  ...formData,
                  status: e.target.value as "active" | "inactive",
                })
              }
            >
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>

          {/* Actions */}
          <div className="flex justify-end gap-2 mt-6">
            <button
              type="button"
              onClick={onClose}
              className="text-sm text-gray-600 hover:underline"
            >
              Cancel
            </button>
            <button
              type="submit"
              className="bg-[#0375D8] text-white px-4 py-2 text-sm rounded-md hover:bg-blue-700"
            >
              {initialData ? "Update" : "Create"}
            </button>
          </div>
        </form>
      </div>
    </div>
  );
}
