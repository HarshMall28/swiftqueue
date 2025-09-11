interface Props {
  value: string;
  onChange: (value: string) => void;
}

export default function FilterDropdown({ value, onChange }: Props) {
  return (
    <div className="mb-4">
      <select
        className="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg p-2"
        value={value}
        onChange={(e) => onChange(e.target.value)}
      >
        <option value="">All Statuses</option>
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
      </select>
    </div>
  );
}
