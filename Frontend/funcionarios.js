        function formatarData(data) {
            const options = { day: '2-digit', month: '2-digit', year: 'numeric' };
            return new Date(data).toLocaleDateString('pt-BR', options);
        }

        function carregarListaFuncionarios(funcionariosParaExibir = funcionarios) {
            const lista = document.getElementById('listaFuncionarios');
            lista.innerHTML = '';

            if (funcionariosParaExibir.length === 0) {
                lista.innerHTML = `
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-users text-4xl mb-2 text-gray-300"></i>
                            <p class="text-lg">Nenhum funcionário encontrado</p>
                            <p class="text-sm">Tente ajustar os filtros de pesquisa</p>
                        </td>
                    </tr>
                `;
                return;
            }

            funcionariosParaExibir.forEach(funcionario => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50 transition-colors';
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10">
                                <img class="h-10 w-10 rounded-full object-cover" 
                                     src="${funcionario.foto}" 
                                     alt="${funcionario.nome}">
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">
                                    ${funcionario.nome}
                                </div>
                                <div class="text-sm text-gray-500">
                                    ${funcionario.primeiroNome}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900 font-mono">${funcionario.id}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    ${getCorDepartamento(funcionario.departamento)}">
                            ${funcionario.departamentoNome}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">${funcionario.email}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        ${formatarData(funcionario.dataCadastro)}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <button class="text-blue-600 hover:text-blue-900" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="text-green-600 hover:text-green-900" title="Visualizar">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="text-red-600 hover:text-red-900" title="Excluir">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                `;
                lista.appendChild(row);
            });

       
            document.getElementById('totalFuncionarios').textContent = funcionariosParaExibir.length;
            document.getElementById('mostrandoDe').textContent = '1';
            document.getElementById('mostrandoAte').textContent = funcionariosParaExibir.length;
            document.getElementById('totalRegistros').textContent = funcionariosParaExibir.length;
        }


        function getCorDepartamento(departamento) {
            const cores = {
                ti: 'bg-blue-100 text-blue-800',
                rh: 'bg-green-100 text-green-800',
                financeiro: 'bg-purple-100 text-purple-800',
                vendas: 'bg-yellow-100 text-yellow-800',
                marketing: 'bg-pink-100 text-pink-800',
                operacoes: 'bg-indigo-100 text-indigo-800'
            };
            return cores[departamento] || 'bg-gray-100 text-gray-800';
        }

        // Função de pesquisa
        function pesquisarFuncionarios() {
            const termo = document.getElementById('searchInput').value.toLowerCase();
            const departamento = document.getElementById('filterDepartamento').value;

            const resultados = funcionarios.filter(funcionario => {
                const matchNome = funcionario.nome.toLowerCase().includes(termo) || 
                                funcionario.primeiroNome.toLowerCase().includes(termo) ||
                                funcionario.email.toLowerCase().includes(termo);
                const matchDepartamento = !departamento || funcionario.departamento === departamento;
                
                return matchNome && matchDepartamento;
            });

            carregarListaFuncionarios(resultados);
        }

    
        document.getElementById('searchInput').addEventListener('input', pesquisarFuncionarios);
        document.getElementById('filterDepartamento').addEventListener('change', pesquisarFuncionarios);
        document.getElementById('btnFiltrar').addEventListener('click', pesquisarFuncionarios);

        // Carregar lista inicial
        carregarListaFuncionarios();