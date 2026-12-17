import json
import urllib.error
import urllib.request
import tkinter as tk
from tkinter import messagebox, ttk

API_URL = "https://pas.spyte.xyz/z13/api_mobile.php"


class TodoDesktopApp(tk.Tk):
    def __init__(self):
        super().__init__()
        self.title("ToDo Desktop – Zadanie 13")
        self.geometry("760x480")
        self.minsize(600, 380)

        self.current_user = None
        self.current_pass = None

        self.container = ttk.Frame(self, padding=16)
        self.container.pack(fill="both", expand=True)

        self.show_login()

    def clear_view(self):
        for widget in self.container.winfo_children():
            widget.destroy()

    def api_fetch_tasks(self, username: str, password: str) -> dict:
        payload = json.dumps({"user": username, "pass": password}).encode("utf-8")
        req = urllib.request.Request(
            API_URL,
            data=payload,
            headers={"Content-Type": "application/json"},
            method="POST",
        )
        try:
            with urllib.request.urlopen(req, timeout=8) as resp:
                return json.loads(resp.read().decode("utf-8"))
        except urllib.error.HTTPError as e:
            return {"status": "error", "message": f"Błąd HTTP {e.code}"}
        except urllib.error.URLError as e:
            return {"status": "error", "message": f"Brak połączenia z serwerem: {e.reason}"}
        except Exception as e:
            return {"status": "error", "message": f"Błąd: {e}"}

    def show_login(self):
        self.clear_view()
        self.current_user = None
        self.current_pass = None

        frame = ttk.Frame(self.container)
        frame.place(relx=0.5, rely=0.45, anchor="center")

        ttk.Label(frame, text="System ToDo – Logowanie", font=("Segoe UI", 16, "bold")).grid(
            row=0, column=0, columnspan=2, pady=(0, 16)
        )

        ttk.Label(frame, text="Login:", font=("Segoe UI", 10)).grid(row=1, column=0, sticky="e", padx=6, pady=6)
        self.user_entry = ttk.Entry(frame, width=28)
        self.user_entry.grid(row=1, column=1, pady=6)
        self.user_entry.focus()

        ttk.Label(frame, text="Hasło:", font=("Segoe UI", 10)).grid(row=2, column=0, sticky="e", padx=6, pady=6)
        self.pass_entry = ttk.Entry(frame, width=28, show="*")
        self.pass_entry.grid(row=2, column=1, pady=6)

        self.status_label = ttk.Label(frame, text="", foreground="#dc3545")
        self.status_label.grid(row=3, column=0, columnspan=2, pady=(4, 8))

        login_btn = ttk.Button(frame, text="Zaloguj", command=self.do_login)
        login_btn.grid(row=4, column=0, columnspan=2, ipadx=24, ipady=4)

        self.bind("<Return>", lambda _e: self.do_login())

    def do_login(self):
        username = self.user_entry.get().strip()
        password = self.pass_entry.get()
        if not username or not password:
            self.status_label.config(text="Podaj login i hasło.", foreground="#dc3545")
            return

        self.status_label.config(text="Łączenie...", foreground="#555")
        self.update_idletasks()

        res = self.api_fetch_tasks(username, password)
        if res.get("status") != "ok":
            self.status_label.config(text=res.get("message", "Błąd logowania."), foreground="#dc3545")
            return

        self.current_user = res["user"]
        self.current_pass = password
        self.unbind("<Return>")
        self.show_tasks(res.get("tasks", []))

    def show_tasks(self, tasks: list):
        self.clear_view()

        header = ttk.Frame(self.container)
        header.pack(fill="x", pady=(0, 8))

        ttk.Label(
            header,
            text=f"Witaj, {self.current_user} — niedokończone podzadania (<100%)",
            font=("Segoe UI", 13, "bold"),
        ).pack(side="left")

        ttk.Button(header, text="Wyloguj", command=self.show_login).pack(side="right", padx=(6, 0))
        ttk.Button(header, text="Odśwież", command=self.refresh_tasks).pack(side="right")

        ttk.Label(
            self.container,
            text=f"Liczba wyświetlanych podzadań: {len(tasks)}",
            foreground="#555",
        ).pack(anchor="w", pady=(0, 6))

        # Osobna ramka na tabelę i scrollbar
        table_frame = ttk.Frame(self.container)
        table_frame.pack(fill="both", expand=True)

        columns = ("zadanie", "manager", "wykonawca", "podzadanie", "stan")
        tree = ttk.Treeview(table_frame, columns=columns, show="headings", height=14)
        tree.heading("zadanie", text="Zadanie")
        tree.heading("manager", text="Project Manager")
        tree.heading("wykonawca", text="Wykonawca")
        tree.heading("podzadanie", text="Podzadanie")
        tree.heading("stan", text="Stan (%)")

        tree.column("zadanie", width=150)
        tree.column("manager", width=110)
        tree.column("wykonawca", width=100)
        tree.column("podzadanie", width=220)
        tree.column("stan", width=75, anchor="center")

        tree.tag_configure("zero", foreground="#dc3545")   # 0% - czerwony
        tree.tag_configure("mid", foreground="#212529")    # 1..99% - czarny

        scrollbar = ttk.Scrollbar(table_frame, orient="vertical", command=tree.yview)
        tree.configure(yscrollcommand=scrollbar.set)

        tree.pack(side="left", fill="both", expand=True)
        scrollbar.pack(side="right", fill="y")

        for t in tasks:
            stan = int(t["stan"])
            tag = "zero" if stan == 0 else "mid"
            tree.insert(
                "",
                "end",
                values=(
                    t["nazwa_zadania"],
                    t["manager_name"],
                    t.get("executor_name", self.current_user),
                    t["nazwa_podzadania"],
                    f"{stan}%",
                ),
                tags=(tag,),
            )

        if not tasks:
            tree.insert(
                "",
                "end",
                values=("Brak niedokończonych zadań!", "—", "—", "Wszystko wykonane na 100%", "100%"),
            )

    def refresh_tasks(self):
        res = self.api_fetch_tasks(self.current_user, self.current_pass)
        if res.get("status") != "ok":
            messagebox.showerror("Błąd", res.get("message", "Nie udało się odświeżyć listy."))
            return
        self.show_tasks(res.get("tasks", []))


if __name__ == "__main__":
    app = TodoDesktopApp()
    app.mainloop()
