export type VisitorVisit = {
  id: number;
  visitor_id: number;
  entry_at: string;
  exit_at: string | null;
  created_at: string;
  updated_at: string;
  deleted_at: string | null;
};

export type Visitor = {
  id: number;
  full_name: string;
  birth_date: string | null;
  position: string | null;
  phone: string | null;
  department_id: number | null;
  document_type: 'passport' | 'license' | 'other' | null;
  document_data: Record<string, unknown> | null;
  remark: string | null;
  created_at: string;
  updated_at: string;
  deleted_at: string | null;
  department: { id: number; name: string } | null;
  latest_visit?: VisitorVisit | null;
  visits?: VisitorVisit[];
};

export type VisitorTableItem = {
  id: number;
  entry_datetime: string | null;
  exit_datetime: string | null;
  name: string;
  birthday: string | null;
  position: string;
  department: string;
  phone: string;
  document: { title: string; details: string };
  remark: string;
};

export type VisitorMeta = {
  current_page: number;
  last_page: number;
  total: number;
  per_page: number;
};

export type VisitorListResponse = {
  items: Visitor[];
  meta: VisitorMeta;
};

export type VisitorListParams = {
  page: number;
  perPage: number;
  search?: string;
  sortBy?: string;
  sortDir?: 'asc' | 'desc';
};

export type VisitorPayload = {
  full_name: string;
  department_id: number | null;
  birth_date: string | null;
  position: string;
  phone: string;
  document_type: 'passport' | 'license' | 'other';
  document_data: Record<string, unknown>;
  entry_at: string | null;
  exit_at: string | null;
  remark: string;
};