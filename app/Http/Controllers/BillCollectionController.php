<?php

namespace App\Http\Controllers;

use App\Models\BillCollection;
use App\Models\BillCollectionDoc;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use NumberToWords\NumberToWords;

class BillCollectionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Document Validation
    |--------------------------------------------------------------------------
    */

    private function documentValidationRules()
    {
        return [
            'documents' => 'nullable|array',
            'documents.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv|max:10240',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Store One Document
    |--------------------------------------------------------------------------
    */

    private function storeDocument($file, $billCollectionId)
    {
        $directory = public_path(
            'upload/document/' . $billCollectionId
        );

        File::ensureDirectoryExists($directory);

        $extension = strtolower(
            $file->getClientOriginalExtension()
        );

        $documentName = uniqid('document_', true) . '.' . $extension;

        $file->move($directory, $documentName);

        return $documentName;
    }

    /*
    |--------------------------------------------------------------------------
    | Upload Multiple Documents
    |--------------------------------------------------------------------------
    */

    private function uploadDocuments($files, $billCollectionId)
    {
        if (empty($files)) {
            return;
        }

        $uploadedFiles = [];

        try {
            foreach ($files as $file) {

                $documentName = $this->storeDocument(
                    $file,
                    $billCollectionId
                );

                $uploadedFiles[] = $documentName;

                $document = new BillCollectionDoc();

                $document->bill_collection_id = $billCollectionId;
                $document->documents = $documentName;
                $document->add_user = Auth::id();

                $document->save();
            }

        } catch (\Throwable $e) {

            // Remove uploaded files if an error occurs.
            foreach ($uploadedFiles as $uploadedFile) {

                $path = public_path(
                    'upload/document/' .
                    $billCollectionId . '/' .
                    $uploadedFile
                );

                if (File::exists($path)) {
                    File::delete($path);
                }
            }

            throw $e;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | All Bill Collections
    |--------------------------------------------------------------------------
    */

    public function AllBillCollections()
    {
        $billCollections = BillCollection::orderBy('id', 'desc')->get();

        $billCollectionDocs = BillCollectionDoc::all();

        return view('bill-collection.all-bill-collection', [
            'bill_collections' => $billCollections,
            'bill_collection_docs' => $billCollectionDocs,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Add Bill Collection Page
    |--------------------------------------------------------------------------
    */

    public function AddBillCollection()
    {
        $projects = Project::where('status', 2)->get();

        return view('bill-collection.add-bill-collection', [
            'projects' => $projects,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Store Bill Collection
    |--------------------------------------------------------------------------
    */

    public function PostBillCollection(Request $request)
    {
        $validated = $request->validate(array_merge([

            'project_name' => 'required',
            'billing_date' => 'required|date',
            'requested_by' => 'nullable|string|max:255',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string|max:255',
            'cash_memo' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'account_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255',

        ], $this->documentValidationRules()));

        $billCollectionId = BillCollection::insertGetId([

            'project_name' => $validated['project_name'],
            'billing_date' => $validated['billing_date'] ?? null,
            'requested_by' => $validated['requested_by'] ?? null,
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'] ?? null,
            'cash_memo' => $validated['cash_memo'] ?? null,
            'bank_name' => $validated['bank_name'] ?? null,
            'account_name' => $validated['account_name'] ?? null,
            'account_number' => $validated['account_number'] ?? null,
            'add_user' => Auth::id(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

        ]);

        $this->uploadDocuments(
            $request->file('documents', []),
            $billCollectionId
        );

        return redirect()->route('AllBillCollections')
            ->with('success', 'Bill Collection Added Successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | Edit Bill Collection Page
    |--------------------------------------------------------------------------
    */

    public function EditBillCollection($id)
    {
        $billCollection = BillCollection::findOrFail($id);

        $billCollectionDocs = BillCollectionDoc::where(
            'bill_collection_id',
            $billCollection->id
        )->get();

        $projects = Project::where('status', 2)->get();

        return view('bill-collection.edit-bill-collection', [
            'bill_collection' => $billCollection,
            'projects' => $projects,
            'bill_collection_docs' => $billCollectionDocs,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Update Bill Collection
    |--------------------------------------------------------------------------
    */

    public function UpdateBillCollection(Request $request)
    {
        $validated = $request->validate([

            'id' => 'required|integer',
            'project_name' => 'required',
            'billing_date' => 'required|date',
            'requested_by' => 'nullable|string|max:255',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string|max:255',
            'cash_memo' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'account_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255',

        ]);

        $update = BillCollection::findOrFail($validated['id']);

        $update->project_name = $validated['project_name'];
        $update->billing_date = $validated['billing_date'] ?? null;
        $update->requested_by = $validated['requested_by'] ?? null;
        $update->amount = $validated['amount'];
        $update->payment_method = $validated['payment_method'] ?? null;
        $update->cash_memo = $validated['cash_memo'] ?? null;
        $update->bank_name = $validated['bank_name'] ?? null;
        $update->account_name = $validated['account_name'] ?? null;
        $update->account_number = $validated['account_number'] ?? null;
        $update->update_user = Auth::id();

        $update->save();

        return redirect()->route('AllBillCollections')
            ->with('success', 'Bill Collection Updated Successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | Upload Additional Documents
    |--------------------------------------------------------------------------
    */

    public function UpdateBillCollectionDoc(Request $request)
    {
        $validated = $request->validate(array_merge([

            'id' => 'required|integer',

        ], $this->documentValidationRules()));

        $billCollection = BillCollection::findOrFail($validated['id']);

        $this->uploadDocuments(
            $request->file('documents', []),
            $billCollection->id
        );

        return redirect()->route('EditBillCollection', $billCollection->id)
            ->with('success', 'Bill Collection Documents Updated Successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | View Bill Collection
    |--------------------------------------------------------------------------
    */

    public function ViewBillCollection($id)
    {
        $billCollection = BillCollection::findOrFail($id);

        $billCollections = BillCollection::where(
            'project_name',
            $billCollection->project_name
        )->get();

        $billCollectionDocs = BillCollectionDoc::where(
            'bill_collection_id',
            $billCollection->id
        )->get();

        $totalBillCollections = BillCollection::where(
            'project_name',
            $billCollection->project_name
        )->sum('amount');

        $numberToWords = new NumberToWords();

        $numberTransformer = $numberToWords->getNumberTransformer('en');

        return view('bill-collection.view-bill-collection', [
            'bill_collection' => $billCollection,
            'bill_collections' => $billCollections,
            'bill_collection_docs' => $billCollectionDocs,
            'total_bill_collections' => $totalBillCollections,
            'numberTransformer' => $numberTransformer,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Trash Bill Collections
    |--------------------------------------------------------------------------
    */

    public function TrashBillCollections()
    {
        $billCollections = BillCollection::onlyTrashed()->get();

        $billCollectionDocs = BillCollectionDoc::all();

        return view('bill-collection.trash-bill-collection', [
            'bill_collections' => $billCollections,
            'bill_collection_docs' => $billCollectionDocs,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Bill Collection (Soft Delete)
    |--------------------------------------------------------------------------
    */

    public function DeleteBillCollection($id)
    {
        $billCollection = BillCollection::findOrFail($id);

        $billCollection->delete();

        return back()->with(
            'delete',
            'Bill Collection Deleted Successfully'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Individual Document
    |--------------------------------------------------------------------------
    */

    public function DeleteBillCollectionDoc($id)
    {
        $document = BillCollectionDoc::findOrFail($id);

        $documentPath = public_path(
            'upload/document/' .
            $document->bill_collection_id . '/' .
            $document->documents
        );

        if (File::exists($documentPath)) {
            File::delete($documentPath);
        }

        $document->forceDelete();

        return back()->with(
            'delete',
            'Bill Collection Document Deleted Successfully'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Restore Bill Collection
    |--------------------------------------------------------------------------
    */

    public function RestoreBillCollection($id)
    {
        BillCollection::withTrashed()
            ->findOrFail($id)
            ->restore();

        return back()->with(
            'success',
            'Bill Collection Restored Successfully'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Permanently Delete Bill Collection
    |--------------------------------------------------------------------------
    */

    public function PermanentDeleteBillCollection($id)
    {
        $billCollection = BillCollection::onlyTrashed()
            ->findOrFail($id);

        $documents = BillCollectionDoc::where(
            'bill_collection_id',
            $billCollection->id
        )->get();

        foreach ($documents as $document) {

            $documentPath = public_path(
                'upload/document/' .
                $document->bill_collection_id . '/' .
                $document->documents
            );

            if (File::exists($documentPath)) {
                File::delete($documentPath);
            }

            $document->forceDelete();
        }

        $billCollection->forceDelete();

        return back()->with(
            'delete',
            'Bill Collection Permanently Deleted Successfully'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Print Bill Collection
    |--------------------------------------------------------------------------
    */

    public function PrintBillCollection($id)
    {
        $billCollection = BillCollection::findOrFail($id);

        $billCollections = BillCollection::where(
            'project_name',
            $billCollection->project_name
        )->get();

        $billCollectionDocs = BillCollectionDoc::where(
            'bill_collection_id',
            $billCollection->id
        )->get();

        $totalBillCollections = BillCollection::where(
            'project_name',
            $billCollection->project_name
        )->sum('amount');

        $numberToWords = new NumberToWords();

        $numberTransformer = $numberToWords->getNumberTransformer('en');

        return view('bill-collection.print-bill-collection', [
            'bill_collection' => $billCollection,
            'bill_collections' => $billCollections,
            'bill_collection_docs' => $billCollectionDocs,
            'total_bill_collections' => $totalBillCollections,
            'numberTransformer' => $numberTransformer,
        ]);
    }
}
