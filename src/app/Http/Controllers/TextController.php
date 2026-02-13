<?php

namespace App\Http\Controllers;

use App\Services\TextService;
use App\Services\QdrantService;
use App\Services\OllamaService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TextController extends Controller
{
    private TextService $textService;
    private QdrantService $qdrant;
    private OllamaService $ollama;

    public function __construct(
        TextService $textService,
        QdrantService $qdrant,
        OllamaService $ollama
    ) {
        $this->textService = $textService;
        $this->qdrant = $qdrant;
        $this->ollama = $ollama;
    }

    /**
     * Display list of all texts
     */
    public function index()
    {
        try {
            $texts = $this->textService->getAll();
            $health = $this->textService->checkHealth();
            
            return view('texts.index', [
                'texts' => $texts,
                'health' => $health,
            ]);
        } catch (\Exception $e) {
            return view('texts.index', [
                'texts' => [],
                'error' => $e->getMessage(),
                'health' => $this->textService->checkHealth(),
            ]);
        }
    }

    /**
     * Show form to create new text
     */
    public function create()
    {
        return view('texts.create');
    }

    /**
     * Store a new text
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'text' => 'required|string|min:10|max:10000',
            ]);
            
            $text = $this->textService->create($validated['text']);
            
            return redirect()->route('texts.index')
                ->with('success', 'Текст успешно добавлен');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Ошибка при сохранении: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show form to edit text
     */
    public function edit(string $id)
    {
        try {
            $text = $this->textService->getById($id);
            
            if (!$text) {
                return redirect()->route('texts.index')
                    ->with('error', 'Текст не найден');
            }
            
            return view('texts.edit', compact('text'));
        } catch (\Exception $e) {
            return redirect()->route('texts.index')
                ->with('error', 'Ошибка: ' . $e->getMessage());
        }
    }

    /**
     * Update an existing text
     */
    public function update(Request $request, string $id)
    {
        try {
            $validated = $request->validate([
                'text' => 'required|string|min:10|max:10000',
            ]);
            
            $text = $this->textService->update($id, $validated['text']);
            
            if (!$text) {
                return redirect()->route('texts.index')
                    ->with('error', 'Текст не найден');
            }
            
            return redirect()->route('texts.index')
                ->with('success', 'Текст успешно обновлён');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Ошибка при обновлении: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Delete a text
     */
    public function destroy(string $id)
    {
        try {
            $deleted = $this->textService->delete($id);
            
            if (!$deleted) {
                return redirect()->route('texts.index')
                    ->with('error', 'Не удалось удалить текст');
            }
            
            return redirect()->route('texts.index')
                ->with('success', 'Текст успешно удалён');
        } catch (\Exception $e) {
            return redirect()->route('texts.index')
                ->with('error', 'Ошибка при удалении: ' . $e->getMessage());
        }
    }

    /**
     * API: Get all texts as JSON
     */
    public function apiIndex()
    {
        try {
            $texts = $this->textService->getAll();
            return response()->json([
                'success' => true,
                'data' => $texts,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * API: Get single text
     */
    public function apiShow(string $id)
    {
        try {
            $text = $this->textService->getById($id);
            
            if (!$text) {
                return response()->json([
                    'success' => false,
                    'error' => 'Text not found',
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'data' => $text,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * API: Create text
     */
    public function apiStore(Request $request)
    {
        try {
            $validated = $request->validate([
                'text' => 'required|string|min:10|max:10000',
            ]);
            
            $text = $this->textService->create($validated['text']);
            
            return response()->json([
                'success' => true,
                'data' => $text,
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * API: Update text
     */
    public function apiUpdate(Request $request, string $id)
    {
        try {
            $validated = $request->validate([
                'text' => 'required|string|min:10|max:10000',
            ]);
            
            $text = $this->textService->update($id, $validated['text']);
            
            if (!$text) {
                return response()->json([
                    'success' => false,
                    'error' => 'Text not found',
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'data' => $text,
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * API: Delete text
     */
    public function apiDestroy(string $id)
    {
        try {
            $deleted = $this->textService->delete($id);
            
            if (!$deleted) {
                return response()->json([
                    'success' => false,
                    'error' => 'Failed to delete text',
                ], 400);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Text deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * API: Health check
     */
    public function health()
    {
        return response()->json($this->textService->checkHealth());
    }
}
