<?php

namespace App\Http\Controllers;

use App\Models\Expenses;
use App\Models\ExpensesCategory;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use NumberToWords\NumberToWords;

class ExpensesController extends Controller
{
    // Display expense categories
    public function ExpensesCategory(Request $request)
    {
        $categories = ExpensesCategory::orderBy('id', 'desc')->get();

        return view('expenses.expenses-category', [
            'categories' => $categories,
        ]);
    }

    // Add expense category
    public function PostExpenseCategory(Request $request)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|max:255',
            'default' => 'nullable',
        ]);

        $data = new ExpensesCategory();

        $data->category_name = $validated['category_name'];
        $data->default = $validated['default'] ?? 0;
        $data->add_user = Auth::id();
        $data->save();

        return back()->with('success', 'Category Added Successfully');
    }

    // Edit expense category
    public function EditExpenseCategory($id)
    {
        $category = ExpensesCategory::findOrFail($id);

        return view('expenses.edit-expense-category', [
            'category' => $category,
        ]);
    }

    // Update expense category
    public function UpdateExpenseCategory(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer',
            'category_name' => 'required|string|max:255',
            'default' => 'nullable',
        ]);

        $update = ExpensesCategory::findOrFail($validated['id']);

        $update->category_name = $validated['category_name'];
        $update->default = $validated['default'] ?? 0;
        $update->update_user = Auth::id();
        $update->save();

        return redirect()->route('ExpensesCategory')
            ->with('success', 'Category Updated Successfully');
    }

    // Display deleted expense categories
    public function TrashExpensesCategory(Request $request)
    {
        $categories = ExpensesCategory::onlyTrashed()->get();

        return view('expenses.trash-expenses-category', [
            'categories' => $categories,
        ]);
    }

    // Delete expense category
    public function DeleteExpenseCategory($id)
    {
        $category = ExpensesCategory::findOrFail($id);
        $category->delete();

        return back()->with(
            'CategoryDeleted',
            'Category Deleted Successfully'
        );
    }

    // Restore expense category
    public function RestoreExpenseCategory($id)
    {
        $category = ExpensesCategory::onlyTrashed()->findOrFail($id);
        $category->restore();

        return back()->with(
            'CategoryRestored',
            'Category Restored Successfully'
        );
    }

    // Permanently delete expense category
    public function PermanentDeleteExpenseyCategory($id)
    {
        $category = ExpensesCategory::onlyTrashed()->findOrFail($id);
        $category->forceDelete();

        return back()->with(
            'CategoryPermanentlyDeleted',
            'Category Permanently Deleted Successfully'
        );
    }

    // Display all expenses
    public function AllExpenses(Request $request)
    {
        $expenses = Expenses::orderBy('id', 'desc')->get();
        $projects = Project::all();
        $categories = ExpensesCategory::all();

        return view('expenses.all-expenses', [
            'expenses' => $expenses,
            'projects' => $projects,
            'categories' => $categories,
        ]);
    }

    // Display add expense form
    public function AddExpense()
    {
        $projects = Project::all();
        $categories = ExpensesCategory::all();

        return view('expenses.add-expense', [
            'projects' => $projects,
            'categories' => $categories,
        ]);
    }

    // Allowed invoice file types
    private function invoiceValidationRule()
    {
        return 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv|max:10240';
    }

    // Store invoice file
    private function storeInvoice($file)
    {
        $directory = public_path('upload/expenses');

        File::ensureDirectoryExists($directory);

        $extension = strtolower($file->getClientOriginalExtension());

        $invoiceName = uniqid('invoice_', true) . '.' . $extension;

        $file->move($directory, $invoiceName);

        return $invoiceName;
    }

    // Add new expense
    public function PostExpense(Request $request)
    {
        $validated = $request->validate([
            'project' => 'required|integer',
            'expense_name' => 'required|string|max:255',
            'expense_type' => 'nullable|integer',
            'amount' => 'nullable|numeric|min:0',
            'given_date' => 'nullable|date',
            'invoice' => $this->invoiceValidationRule(),
        ]);

        $data = new Expenses();

        $data->project = $validated['project'];
        $data->expense_type = $validated['expense_type'] ?? null;
        $data->expense_name = $validated['expense_name'];
        $data->amount = $validated['amount'] ?? null;
        $data->given_date = $validated['given_date'] ?? null;

        $newInvoice = null;

        if ($request->hasFile('invoice')) {
            $newInvoice = $this->storeInvoice(
                $request->file('invoice')
            );

            $data->invoice = $newInvoice;
        }

        try {
            $data->add_user = Auth::id();
            $data->save();
        } catch (\Throwable $e) {
            if ($newInvoice) {
                $path = public_path('upload/expenses/' . $newInvoice);

                if (File::exists($path)) {
                    File::delete($path);
                }
            }

            throw $e;
        }

        return redirect()->route('AllExpenses')
            ->with('success', 'Expense Added Successfully');
    }

    // Edit expense
    public function EditExpense($id)
    {
        $expense = Expenses::findOrFail($id);
        $projects = Project::all();
        $categories = ExpensesCategory::all();

        return view('expenses.edit-expense', [
            'expense' => $expense,
            'projects' => $projects,
            'categories' => $categories,
        ]);
    }

    // Update expense
    public function UpdateExpense(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer',
            'project' => 'required|integer',
            'expense_name' => 'required|string|max:255',
            'expense_type' => 'nullable|integer',
            'amount' => 'nullable|numeric|min:0',
            'given_date' => 'nullable|date',
            'invoice' => $this->invoiceValidationRule(),
        ]);

        $expense = Expenses::findOrFail($validated['id']);

        $expense->project = $validated['project'];
        $expense->expense_type = $validated['expense_type'] ?? null;
        $expense->expense_name = $validated['expense_name'];
        $expense->amount = $validated['amount'] ?? null;
        $expense->given_date = $validated['given_date'] ?? null;

        $oldInvoice = $expense->invoice;
        $newInvoice = null;

        // Upload new invoice only if a file is selected
        if ($request->hasFile('invoice')) {
            $newInvoice = $this->storeInvoice(
                $request->file('invoice')
            );

            $expense->invoice = $newInvoice;
        }

        $expense->update_user = Auth::id();

        try {
            $expense->save();

            // Delete old invoice after successful database update
            if ($newInvoice && $oldInvoice) {
                $oldPath = public_path('upload/expenses/' . $oldInvoice);

                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }
        } catch (\Throwable $e) {
            // Remove newly uploaded file if database update fails
            if ($newInvoice) {
                $newPath = public_path('upload/expenses/' . $newInvoice);

                if (File::exists($newPath)) {
                    File::delete($newPath);
                }
            }

            throw $e;
        }

        return redirect()->route('AllExpenses')
            ->with('success', 'Expense Updated Successfully');
    }

    // Display deleted expenses
    public function TrashExpenses(Request $request)
    {
        $expenses = Expenses::onlyTrashed()->get();

        return view('expenses.trash-expenses', [
            'expenses' => $expenses,
        ]);
    }

    // View individual expense
    public function ViewExpense($id)
    {
        $expense = Expenses::findOrFail($id);

        $numberToWords = new NumberToWords();

        $numberTransformer = $numberToWords->getNumberTransformer('en');

        return view('expenses.view-expense', [
            'expense' => $expense,
            'numberTransformer' => $numberTransformer,
        ]);
    }

    // Delete expense
    public function DeleteExpense($id)
    {
        $expense = Expenses::findOrFail($id);
        $expense->delete();

        return back()->with(
            'delete',
            'Expense Deleted Successfully'
        );
    }

    // Restore expense
    public function RestoreExpense($id)
    {
        $expense = Expenses::onlyTrashed()->findOrFail($id);
        $expense->restore();

        return back()->with(
            'success',
            'Expense Restored Successfully'
        );
    }

    // Permanently delete expense
    public function PermanentDeleteExpensey($id)
    {
        $expense = Expenses::onlyTrashed()->findOrFail($id);
        $expense->forceDelete();

        return back()->with(
            'delete',
            'Expense Permanently Deleted Successfully'
        );
    }
}
